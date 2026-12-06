# SaniaTrace — System Architecture & Technical Specifications

This document outlines the software engineering architecture, service layer patterns, request lifecycle, security boundary enforcement, and integration resilience of the **SaniaTrace** Global Shipment Visibility & Tracking Platform.

---

## 1. System Architecture Overview

SaniaTrace is designed following a **Clean Layered Architecture** pattern in Laravel 12. Business logic, state machine progression, external API resilience, and transactional integrity are strictly encapsulated inside the **Service Layer**, keeping HTTP Controllers thin and focused purely on HTTP request/response orchestration.

```mermaid
flowchart TD
    subgraph Clients["Presentation & Client Layer"]
        Browser["Desktop & Mobile Web Browsers\n(Blade, Tailwind CSS v4, Alpine.js, Leaflet.js, Chart.js)"]
        ApiClient["External REST API Consumers / Postman\n(Sanctum Bearer Token Authenticated)"]
    end

    subgraph EntryPoint["HTTP Routing & Middleware Boundary"]
        WebRoutes["Web Routing (routes/web.php)\nSession Auth, CSRF Protection"]
        ApiRoutes["REST API Routing (routes/api.php)\nSanctum Stateless Token Auth"]
        RoleMiddleware["Role Middleware (EnsureUserHasRole)\nadmin, operator, customer"]
        FormRequests["FormRequest Validation Layer\n(StoreShipmentRequest, StoreTrackingEventRequest, etc.)"]
    end

    subgraph Authorization["Server-Side Authorization Layer"]
        Policies["Eloquent Authorization Policies\n(ShipmentPolicy, UserPolicy, CarrierPolicy, LocationPolicy)"]
    end

    subgraph Controllers["Controller Orchestration Tier"]
        WebControllers["Web Controllers\n(ShipmentController, DashboardController, ReportController, etc.)"]
        ApiControllers["API Controllers\n(ShipmentApiController, TrackingApiController, AuthController, etc.)"]
    end

    subgraph ServiceLayer["Service & Business Logic Tier"]
        ShipmentSvc["ShipmentService\n- Unique Consignment Numbering\n- State Machine Progression\n- Admin Override Rules"]
        TrackingSvc["TrackingService\n- Append-Only Chronological Validation\n- Coordinate & Checkpoint Updates"]
        EtaSvc["EtaService\n- Deterministic Delay Classification\n- SLA Threshold & Variance Calculation"]
        ExceptionSvc["ExceptionService\n- Anomaly Reporting\n- Resolution Progression Lifecycle"]
        AuditSvc["AuditService\n- Immutable Action Logging\n- Pre/Post Mutation JSON Diffs"]
        NotificationSvc["NotificationService\n- In-App Alert Dispatching\n- Role-Scoped Notice Queues"]
    end

    subgraph Adapters["External Integration Adapters"]
        GeocodingAdapter["GeocodingService\n- Open-Meteo Geocoding API\n- Coordinate Resolution (2s Timeout + 15m Cache)"]
        WeatherAdapter["WeatherService\n- Open-Meteo Marine Forecast API\n- WMO Weather Mapping (2s Timeout + 15m Cache)"]
    end

    subgraph Persistence["Persistence & Database Layer"]
        EloquentModels["Eloquent Models & Relations\n(Ocean-Only Shipments, Ports, Bonded Warehouses, etc.)"]
        Database[("MySQL 8.0 Relational Database\n- 9 Normalized Relational Tables\n- ACID Transaction Guarantees")]
    end

    Browser --> WebRoutes
    ApiClient --> ApiRoutes

    WebRoutes --> RoleMiddleware
    ApiRoutes --> RoleMiddleware
    RoleMiddleware --> FormRequests
    FormRequests --> Policies
    Policies --> WebControllers
    Policies --> ApiControllers

    WebControllers --> ServiceLayer
    ApiControllers --> ServiceLayer

    ShipmentSvc --> EtaSvc
    ShipmentSvc --> AuditSvc
    ShipmentSvc --> NotificationSvc
    TrackingSvc --> ShipmentSvc
    TrackingSvc --> EtaSvc
    TrackingSvc --> AuditSvc
    TrackingSvc --> NotificationSvc
    ExceptionSvc --> EtaSvc
    ExceptionSvc --> AuditSvc
    ExceptionSvc --> NotificationSvc

    WebControllers -.-> Adapters
    ApiControllers -.-> Adapters

    ServiceLayer --> EloquentModels
    EloquentModels --> Database
```

---

## 2. Request Lifecycle & Security Boundary

### Step 1: Authentication & Transport Security
- **Web Requests:** Handled via stateful session cookies, protected by standard Laravel CSRF token verification and SameSite cookie headers.
- **REST API Requests:** Authenticated statelessly via **Laravel Sanctum** using cryptographically secure Bearer tokens (`Authorization: Bearer <token>`). Tokens are hashed in the database and can be revoked individually upon logout.
- **Exception Sanitization:** In [`bootstrap/app.php`](file:///c:/Users/USER/cargotrace/bootstrap/app.php), all exceptions occurring on `/api/*` routes are intercepted and returned as uniform JSON objects (401, 403, 404, 422, 500) preventing any exposure of PHP stack traces, SQL syntax, or internal filesystem paths.

### Step 2: Role-Based Authorization & Policy Gatekeeping
Authorization is enforced in two defensive rings:
1. **HTTP Middleware Ring:** `EnsureUserHasRole` checks whether the authenticated user possesses the required role(s) to access route groups (e.g., `role:admin` or `role:admin,operator`).
2. **Eloquent Policy Ring:** Before invoking service actions, controllers invoke Laravel Policy methods (`$this->authorize(...)`).
   - For customers, [`ShipmentPolicy@view`](file:///c:/Users/USER/cargotrace/app/Policies/ShipmentPolicy.php) enforces `$shipment->customer_id === $user->id`. Cross-customer accesses receive strict `403 Forbidden` responses.
   - For operators, administrative actions (carrier creation, hub creation, user account management, and terminal consignment deletion) are blocked with `403 Forbidden`.

### Step 3: FormRequest Input Validation
All request payloads are strictly validated before entering controller actions:
- Coordinates are validated between $[-90, +90]$ for latitude and $[-180, +180]$ for longitude.
- Dates must observe proper temporal sequence (`expected_arrival` after `expected_departure`).
- Consignment items require at least one package with positive weight and quantity.

---

## 3. Core Business Services

### 1. `ShipmentService`
Located at [`app/Services/ShipmentService.php`](file:///c:/Users/USER/cargotrace/app/Services/ShipmentService.php), this service orchestrates:
- **Consignment Generation:** Generates collision-resistant format strings (`CT-YYYY-XXXXXX`).
- **State Machine Progression:** Enforces allowed transition paths:
  ```
  CREATED ─────────► BOOKED ─────────► PICKED_UP ─────────► IN_TRANSIT ─────────► DELIVERED (Terminal)
     │                                                                                ▲
     └─────────────► CANCELLED (Terminal)                                            │
                                                                       (Admin Override Only)
  ```
- **Admin Terminal Override:** Once a consignment reaches `DELIVERED`, state alterations are strictly forbidden unless initiated by an authenticated Administrator with explicit `admin_override = true`.
- **Database Transactions:** All operations (`createShipment`, `updateShipment`, `deleteShipment`) run within `DB::transaction()` blocks to guarantee atomicity across shipments, child items, tracking logs, notifications, and audit records.

### 2. `TrackingService`
Located at [`app/Services/TrackingService.php`](file:///c:/Users/USER/cargotrace/app/Services/TrackingService.php), this service guarantees:
- **Append-Only Chronological Ordering:** Rejects retroactive milestone insertion if `event_timestamp` is earlier than the latest logged event timestamp.
- **Geographic Checkpoint Propagation:** Updates the parent shipment's latest recorded latitude, longitude, and checkpoint facility name for instant rendering on Leaflet.js maps.
- **Status Cascade:** When an event alters shipment progression (e.g., vessel departure), the parent consignment's `current_status` updates simultaneously within the same transaction.

### 3. `EtaService`
Located at [`app/Services/EtaService.php`](file:///c:/Users/USER/cargotrace/app/Services/EtaService.php), this service provides deterministic delay evaluation:
- **Variance Calculation:**
  $$\Delta t = \max\left(0, \frac{\text{estimated\_arrival} - \text{expected\_arrival}}{60\text{ minutes}}\right)$$
- **Severity Rule:**
  - $\Delta t = 0$: On-time consignment (`is_delayed = false`, `delay_severity = NULL`).
  - $0 < \Delta t \le 6\text{h}$: `LOW` severity.
  - $6\text{h} < \Delta t \le 24\text{h}$: `MEDIUM` severity.
  - $\Delta t > 24\text{h}$: `HIGH` severity.
- **Configurable Platform Threshold:** Reads `config('cargotrace.delay_threshold_hours', 12)` and dynamically appends tolerance status notices to the explanatory reason.

### 4. `ExceptionService`
Located at [`app/Services/ExceptionService.php`](file:///c:/Users/USER/cargotrace/app/Services/ExceptionService.php), this service coordinates:
- **Formal Anomaly Logging:** Logs disruptions (`CUSTOMS_HOLD`, `PORT_CONGESTION`, `WEATHER_DELAY`, `DOCUMENTATION_ISSUE`, `CARRIER_MECHANICAL`) with initial `OPEN` status.
- **Milestone Mirroring:** Appends a corresponding chronological `EXCEPTION` event into `tracking_events` so the public and authenticated timeline reflects the incident.
- **Structured Progression:**
  ```
  OPEN ─────────► INVESTIGATING ─────────► RESOLVED (Terminal, records resolved_at)
  ```

### 5. `AuditService` & `NotificationService`
- **`AuditService`:** Automatically captures who performed an action, their IP address, user-agent, polymorphic entity targets, and JSON before/after state diffs.
- **`NotificationService`:** Dispatches in-app alerts to consignees when their shipments are created, delayed, updated, or impacted by operational incidents.

---

## 4. External API Integration & Fault Tolerance

SaniaTrace integrates with open-access meteorological and geocoding services with zero external service dependencies (no API keys required):

```
[ Application Controller / Service ]
                │
                ▼ (5-Second Timeout Guard)
    [ HTTP Client Adapter ]
                │
        ┌───────┴───────┐
        ▼               ▼
 [ Open-Meteo ]  [ Open-Meteo ]
 [ Geocoding  ]  [  Weather   ]
```

### 1. `GeocodingService` (`app/Services/External/GeocodingService.php`)
- Calls `https://geocoding-api.open-meteo.com/v1/search`.
- Standardizes maritime port and bonded warehouse location queries into coordinates (`latitude`, `longitude`, `country`, `admin1`).
- Wrapped in a strict 2-second HTTP timeout (`Http::connectTimeout(2)->timeout(2)`) with 15-minute response caching (`Cache::put`) and `try-catch` fallback.

### 2. `WeatherService` (`app/Services/External/WeatherService.php`)
- Calls `https://api.open-meteo.com/v1/forecast` passing the vessel's current coordinates.
- Retrieves live air temperature ($^\circ\text{C}$), wind speed ($\text{km/h}$), and WMO weather condition codes (mapping WMO codes 0–99 to readable maritime conditions like "Clear sky", "Overcast", "Foggy", "Moderate rain", "Thunderstorm").
- Caches successful weather telemetry for 15 minutes (`Cache::put`) with a strict 2-second timeout (`Http::connectTimeout(2)->timeout(2)`), returning `null` gracefully on network failures.

---

## 5. Performance, Caching & Data Integrity

1. **SQL Aggregations & Versioned Dashboard Caching:** `DashboardController` computes KPIs, corridor splits (International vs. Nusantara), and carrier breakdowns via SQL aggregate queries with role/customer-scoped 60-second caching (`Cache::remember`), automatically invalidated via model hooks (`Shipment`, `ShipmentException`, `Carrier`).
2. **Eager Loading Optimization:** Controllers use targeted Eloquent eager loading (`with(['customer', 'carrier', 'originLocation', 'destinationLocation', 'trackingEvents', 'items'])`) to eliminate N+1 database queries.
3. **Chunked & Streaming CSV Export:** The operational SLA export endpoint streams CSV rows dynamically via `Symfony\Component\HttpFoundation\StreamedResponse`, maintaining low memory footprint regardless of database record volume.
4. **Database Transactions:** Every service mutation touches the database within atomic `DB::transaction()` boundaries, guaranteeing that failed milestone creations or exception updates never leave partial database records.
