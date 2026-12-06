# SaniaTrace — Entity-Relationship Diagram (ERD) & Data Dictionary

This document details the database architecture, entity relationships, integrity design decisions, and full data dictionary for the **SaniaTrace** Global Shipment Visibility & Tracking Platform.

---

## 1. Entity-Relationship Diagram (Mermaid ERD)

```mermaid
erDiagram
    users ||--o{ shipments : "places / owns (customer_id)"
    users ||--o{ tracking_events : "records (created_by)"
    users ||--o{ shipment_exceptions : "reports (reported_by)"
    users ||--o{ notifications : "receives (user_id)"
    users ||--o{ audit_logs : "triggers (user_id)"

    carriers ||--o{ shipments : "transports (carrier_id)"
    locations ||--o{ shipments : "originates (origin_location_id)"
    locations ||--o{ shipments : "terminates (destination_location_id)"

    shipments ||--|{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "progresses through"
    shipments ||--o{ shipment_exceptions : "encounters"
    shipments ||--o{ notifications : "referenced by"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role "admin, operator, customer"
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    carriers {
        bigint id PK
        string name
        string code UK "e.g. MAEU, MSCU"
        string contact_email
        string contact_phone
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    locations {
        bigint id PK
        string name
        string code UK "UN/LOCODE e.g. IDJKT"
        string type "Active: PORT, WAREHOUSE (Ocean Freight Only)"
        string city
        string country
        decimal latitude "10,7"
        decimal longitude "10,7"
        timestamp created_at
        timestamp updated_at
    }

    shipments {
        bigint id PK
        string shipment_number UK "e.g. CT-2026-XXXXXX"
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        string cargo_type
        decimal weight_kg "10,2"
        decimal volume_cbm "10,2"
        datetime expected_departure
        datetime expected_arrival
        datetime estimated_arrival
        string current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED"
        boolean is_delayed
        decimal delay_hours "8,2"
        string delay_severity "LOW, MEDIUM, HIGH"
        text delay_reason
        timestamp created_at
        timestamp updated_at
    }

    shipment_items {
        bigint id PK
        bigint shipment_id FK
        string description
        integer quantity
        string unit "crates, pallets, sacks"
        decimal weight_kg "10,2"
        timestamp created_at
        timestamp updated_at
    }

    tracking_events {
        bigint id PK
        bigint shipment_id FK
        string event_type "ORDER_CREATED, CARGO_PICKED_UP, EXCEPTION, etc."
        string status
        datetime event_timestamp
        string location_name
        decimal latitude "10,7"
        decimal longitude "10,7"
        text description
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
    }

    shipment_exceptions {
        bigint id PK
        bigint shipment_id FK
        string type "CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, etc."
        string severity "LOW, MEDIUM, HIGH, CRITICAL"
        string status "OPEN, INVESTIGATING, RESOLVED"
        text description
        datetime detected_at
        datetime resolved_at
        bigint reported_by FK
        timestamp created_at
        timestamp updated_at
    }

    notifications {
        bigint id PK
        bigint user_id FK
        string title
        text message
        bigint shipment_id FK
        timestamp read_at
        timestamp created_at
        timestamp updated_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string action "e.g. shipment.created, shipment.updated"
        string auditable_type "Polymorphic class"
        bigint auditable_id
        json old_values
        json new_values
        string ip_address
        text user_agent
        timestamp created_at
        timestamp updated_at
    }
```

---

## 2. Core Architectural & Database Design Decisions

### 1. Append-Only Tracking Milestone Integrity
Logistics tracking events in `tracking_events` are append-only. No `update` or `delete` operations are permitted on existing milestone records. Every new tracking event:
- Is validated against the latest recorded milestone to enforce strict chronological monotonicity (`event_timestamp >= latestEvent->event_timestamp`).
- Triggers deterministic state machine transitions (`CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED`).
- Records the responsible actor ID (`created_by`) and updates the parent shipment's geospatial coordinates for live map rendering.

### 2. Foreign Key Cascades vs. Deletion Restrictions
- **Cascading Deletions (`onDelete('cascade')`):**
  - Consignment child entities (`shipment_items`, `tracking_events`, `shipment_exceptions`, and user `notifications`) cascade when their parent consignment or user is deleted to ensure zero orphaned child records.
- **Restricted Deletions (`onDelete('restrict')`):**
  - Master data entities (`carriers`, `locations`) cannot be deleted if active shipments reference them, preventing accidental breakage of historical consignment references.
- **Nullified Actor References (`onDelete('set null')`):**
  - Logging tables (`audit_logs`, `tracking_events.created_by`, `shipment_exceptions.reported_by`) set foreign keys to `NULL` if an operator account is purged, permanently preserving historical audit and milestone telemetry.

### 3. High-Precision Coordinate Storage
Coordinates are stored as `DECIMAL(10, 7)`, providing sub-centimeter geographic resolution ($~1.1\text{ cm}$) sufficient for pinpoint port berth, container gate, and transshipment checkpoint tracking without floating-point rounding inaccuracies.

### 4. Robust Database Indexing Strategy
- **Unique Indexes:** `shipments(shipment_number)`, `carriers(code)`, `locations(code)`, and `users(email)`.
- **Search & Filter Indexes:** Composite indexes on `shipments(customer_id, current_status)`, `shipments(carrier_id, is_delayed)`, and `shipments(expected_departure)`.
- **Timeline & Event Indexes:** Indexes on `tracking_events(shipment_id, event_timestamp)` for rapid chronological milestone retrieval.
- **Audit & Notification Indexes:** `audit_logs(auditable_type, auditable_id)` and `notifications(user_id, read_at)`.

---

## 3. Comprehensive Data Dictionary

### Table 1: `users`
Stores authenticated platform actors across administrative, operational, and customer tiers.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `name` | `VARCHAR(255)` | No | None | None | Full personal or company name. |
| `email` | `VARCHAR(255)` | No | None | UNIQUE | Login email identifier. |
| `email_verified_at`| `TIMESTAMP` | Yes | NULL | None | Timestamp of verified email. |
| `password` | `VARCHAR(255)` | No | None | None | Bcrypt-hashed password. |
| `role` | `ENUM` | No | `'customer'`| `'admin','operator','customer'` | Authorization access level. |
| `remember_token` | `VARCHAR(100)` | Yes | NULL | None | Session remember token. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 2: `carriers`
Stores shipping lines and freight operators responsible for consignment transit.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `name` | `VARCHAR(255)` | No | None | None | Official carrier name (e.g., Maersk Line). |
| `code` | `VARCHAR(10)` | No | None | UNIQUE | Standard carrier code (e.g., MAEU, MSCU). |
| `contact_email` | `VARCHAR(255)` | Yes | NULL | Email | Carrier operations email address. |
| `contact_phone` | `VARCHAR(50)` | Yes | NULL | None | Operations telephone number. |
| `is_active` | `TINYINT(1)` | No | `1` | Boolean | Whether carrier is active for bookings. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 3: `locations`
Stores international/domestic maritime seaports (`PORT`) and bonded port warehouses (`WAREHOUSE`). *(While the initial migration retains legacy SQL `ENUM('PORT','AIRPORT','WAREHOUSE','CITY')` for schema backwards compatibility, the Ocean-only application domain strictly validates and displays `PORT` and `WAREHOUSE` via `Location::TYPES`).*

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `name` | `VARCHAR(255)` | No | None | None | Port / Bonded Warehouse name (e.g., Port of Tanjung Priok). |
| `code` | `VARCHAR(10)` | No | None | UNIQUE | UN/LOCODE standard code (e.g., IDJKT, NLRTM). |
| `type` | `ENUM` | No | None | Active: `'PORT','WAREHOUSE'` | Maritime facility functional classification. |
| `city` | `VARCHAR(255)` | No | None | None | City name. |
| `country` | `VARCHAR(255)` | No | None | None | Country name. |
| `latitude` | `DECIMAL(10, 7)`| No | None | Range: -90 to +90 | Geographic latitude in decimal degrees. |
| `longitude` | `DECIMAL(10, 7)`| No | None | Range: -180 to +180 | Geographic longitude in decimal degrees. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 4: `shipments`
Core consignment entity tracking maritime transit status, scheduling, and delay metrics.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `shipment_number`| `VARCHAR(50)` | No | None | UNIQUE | Unique consignment code (e.g., `CT-2026-XXXXXX`). |
| `customer_id` | `BIGINT UNSIGNED` | No | None | FK -> `users(id)` | Consignee / booking customer account. |
| `carrier_id` | `BIGINT UNSIGNED` | No | None | FK -> `carriers(id)` | Operating ocean freight carrier. |
| `origin_location_id` | `BIGINT UNSIGNED`| No| None | FK -> `locations(id)` | Port of departure. |
| `destination_location_id` | `BIGINT UNSIGNED`| No| None | FK -> `locations(id)` | Final port of discharge. |
| `cargo_type` | `VARCHAR(255)` | No | None | None | Classification of goods (e.g. Electronics). |
| `weight_kg` | `DECIMAL(10, 2)`| No | None | > 0 | Total gross weight in kilograms. |
| `volume_cbm` | `DECIMAL(10, 2)`| No | None | > 0 | Total cubic measurement in cubic meters. |
| `expected_departure` | `DATETIME` | No | None | None | Baseline scheduled departure date/time. |
| `expected_arrival` | `DATETIME` | No | None | > departure | Contractual SLA arrival date/time. |
| `estimated_arrival` | `DATETIME` | No | None | >= departure | Dynamic ETA updated by transit telemetry. |
| `current_status` | `ENUM` | No | `'CREATED'` | `'CREATED','BOOKED','PICKED_UP','IN_TRANSIT','DELIVERED','CANCELLED'` | Current state machine lifecycle position. |
| `is_delayed` | `TINYINT(1)` | No | `0` | Boolean | True if ETA exceeds expected SLA. |
| `delay_hours` | `DECIMAL(8, 2)` | No | `0.00` | >= 0 | Total positive delay variance in hours. |
| `delay_severity` | `ENUM` | Yes | NULL | `'LOW','MEDIUM','HIGH'` | Deterministic severity classification. |
| `delay_reason` | `TEXT` | Yes | NULL | None | Explanatory text of delay cause. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 5: `shipment_items`
Stores itemized freight lines and cargo packages packed within a parent consignment.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | FK -> `shipments(id)` ON DELETE CASCADE | Parent consignment identifier. |
| `description` | `VARCHAR(255)` | No | None | None | Commodity item description. |
| `quantity` | `INT UNSIGNED` | No | None | > 0 | Quantity of units. |
| `unit` | `VARCHAR(50)` | No | None | None | Unit packaging type (crates, pallets, sacks). |
| `weight_kg` | `DECIMAL(10, 2)`| No | None | > 0 | Gross weight of line item in kilograms. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 6: `tracking_events`
Stores append-only milestone events forming the chronological voyage timeline.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | FK -> `shipments(id)` ON DELETE CASCADE | Associated consignment. |
| `event_type` | `VARCHAR(100)` | No | None | None | Milestone event code (e.g. `ORDER_CREATED`). |
| `status` | `VARCHAR(50)` | No | None | Valid shipment status | Resulting shipment status after milestone. |
| `event_timestamp`| `DATETIME` | No | None | Chronological | Timestamp when the milestone occurred. |
| `location_name` | `VARCHAR(255)` | No | None | None | Name of physical checkpoint or terminal. |
| `latitude` | `DECIMAL(10, 7)`| Yes | NULL | Range: -90 to +90 | Coordinate latitude of checkpoint. |
| `longitude` | `DECIMAL(10, 7)`| Yes | NULL | Range: -180 to +180| Coordinate longitude of checkpoint. |
| `description` | `TEXT` | Yes | NULL | None | Narrative description or operator notes. |
| `created_by` | `BIGINT UNSIGNED` | Yes | NULL | FK -> `users(id)` ON DELETE SET NULL | Operator or user who logged milestone. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 7: `shipment_exceptions`
Tracks operational disruptions, customs holds, adverse weather, and mechanical delays.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `shipment_id` | `BIGINT UNSIGNED` | No | None | FK -> `shipments(id)` ON DELETE CASCADE | Consignment impacted by disruption. |
| `type` | `ENUM` | No | None | `'CUSTOMS_HOLD','WEATHER_DELAY','PORT_CONGESTION','DOCUMENTATION_ISSUE','CARRIER_MECHANICAL'` | Categorical incident classification. |
| `severity` | `ENUM` | No | None | `'LOW','MEDIUM','HIGH','CRITICAL'` | Operational urgency level. |
| `status` | `ENUM` | No | `'OPEN'` | `'OPEN','INVESTIGATING','RESOLVED'` | Exception resolution lifecycle stage. |
| `description` | `TEXT` | No | None | None | Detailed narrative of incident. |
| `detected_at` | `DATETIME` | No | None | None | Timestamp when anomaly was detected. |
| `resolved_at` | `DATETIME` | Yes | NULL | None | Timestamp when anomaly was resolved. |
| `reported_by` | `BIGINT UNSIGNED` | Yes | NULL | FK -> `users(id)` ON DELETE SET NULL | Operator who recorded the incident. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 8: `notifications`
Stores in-app alert messages for customer and operator attention.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `user_id` | `BIGINT UNSIGNED` | No | None | FK -> `users(id)` ON DELETE CASCADE | Recipient user account. |
| `title` | `VARCHAR(255)` | No | None | None | Brief headline notification title. |
| `message` | `TEXT` | No | None | None | In-depth notification message content. |
| `shipment_id` | `BIGINT UNSIGNED` | Yes | NULL | FK -> `shipments(id)` ON DELETE CASCADE | Related consignment identifier. |
| `read_at` | `TIMESTAMP` | Yes | NULL | None | Timestamp when recipient read the notice. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |

---

### Table 9: `audit_logs`
Immutable compliance audit trail tracking all state and entity modifications across the platform.

| Column | Type | Nullable | Default | Constraints | Description |
|---|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | Auto-inc | PK | Primary identifier. |
| `user_id` | `BIGINT UNSIGNED` | Yes | NULL | FK -> `users(id)` ON DELETE SET NULL | Actor responsible for the modification. |
| `action` | `VARCHAR(100)` | No | None | None | Action identifier (e.g. `shipment.created`). |
| `auditable_type` | `VARCHAR(255)` | No | None | None | Polymorphic Eloquent model class name. |
| `auditable_id` | `BIGINT UNSIGNED` | No | None | None | Polymorphic model primary key ID. |
| `old_values` | `JSON` | Yes | NULL | Valid JSON | Prior state snapshot before mutation. |
| `new_values` | `JSON` | Yes | NULL | Valid JSON | Modified state snapshot after mutation. |
| `ip_address` | `VARCHAR(45)` | Yes | NULL | None | IPv4 or IPv6 client network address. |
| `user_agent` | `TEXT` | Yes | NULL | None | Browser user-agent HTTP header string. |
| `created_at` | `TIMESTAMP` | Yes | NULL | None | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | None | Last update timestamp. |
