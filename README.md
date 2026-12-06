# SaniaTrace — Global Shipment Visibility & Tracking Platform
> *"Track. Monitor. Deliver."* — *Your Cargo Journey, Connected.*

![SaniaTrace Platform Status](https://img.shields.io/badge/Platform-SaniaTrace-0B1F44?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![PHPUnit](https://img.shields.io/badge/Tests-82%20Passed%20(842%20Assertions)-10B981?style=for-the-badge)
![Transport Mode](https://img.shields.io/badge/Mode-Ocean%20Freight%20Only-1D4ED8?style=for-the-badge)
[![Live on Railway](https://img.shields.io/badge/Live_Hosting-Railway-0B0D0E?style=for-the-badge&logo=railway&logoColor=white)](https://saniatrace-production.up.railway.app)

> 🚀 **Live Hosting (Railway Production):** [https://saniatrace-production.up.railway.app](https://saniatrace-production.up.railway.app)
> - 🔍 **Public Live Tracking:** [https://saniatrace-production.up.railway.app](https://saniatrace-production.up.railway.app)
> - 🔐 **Login Portal (Dark Smoked Liquid Glass):** [https://saniatrace-production.up.railway.app/login](https://saniatrace-production.up.railway.app/login)

---

## 1. Executive Summary & Problem Statement

Global ocean freight supply chains are plagued by fragmented communication, opaque milestone tracking, unstandardized ETA calculation, and lack of real-time environmental context. Consignees and logistics operators routinely suffer from:
1. **Unpredictable Delays:** Congestion at major transshipment seaports (e.g., Singapore, Rotterdam) and strict destination customs holds frequently delay vessels without deterministic impact calculations.
2. **Data Isolation & Security Risks:** Weak role-based access control (RBAC) often leads to unauthorized access between competing customers or dangerous manual database overwrites.
3. **Auditability & Integrity Gaps:** Milestone updates frequently suffer from retroactive timestamp tampering, and critical terminal state changes are executed without an immutable audit trail.

### The Solution: SaniaTrace (Ocean Freight Edition)
**SaniaTrace** is an enterprise-grade international **Ocean Freight (Sea Vessel Cargo)** visibility and shipment tracking platform engineered with a strict layered architecture in Laravel 12. Previously supporting multimodal air/land/sea freight, the platform has been refactored to focus exclusively on **maritime container shipping** across **International (`Southeast Asia -> Europe`)** and **Domestic Nusantara (`Indonesia`)** sea corridors — delivering end-to-end vessel tracking, deterministic delay and ETA classification engines, interactive marine mapping with cached Open-Meteo weather telemetry, a Dark Smoked Liquid Glass authentication portal, role-aware analytics dashboards, and a Laravel Sanctum REST API.

---

## 2. Core Features & Scenario Configuration

### Configurable Primary Scenario
SaniaTrace is pre-configured for high-volume intercontinental maritime trade lanes:
- **Primary Trade Lane:** `Southeast Asia -> Europe` (Ports of Tanjung Priok `IDJKT`, Singapore `SGSIN`, Rotterdam `NLRTM`, Hamburg `DEHAM`, Antwerp `BEANR`).
- **Configurable SLA Threshold:** `12 hours` tolerance before delayed status escalation.
- **Primary Exception Focus:** `CUSTOMS_HOLD` and `PORT_CONGESTION` management with structured resolution workflows.
- **Primary Performance KPI:** `On-Time Delivery Rate` and carrier transit reliability benchmarks.

Configuration values are centrally declared in `config/cargotrace.php` and customizable via `.env`:
```dotenv
CARGOTRACE_DELAY_THRESHOLD_HOURS=12
CARGOTRACE_PRIMARY_ROUTE="Southeast Asia -> Europe"
CARGOTRACE_PRIMARY_EXCEPTION=CUSTOMS_HOLD
CARGOTRACE_PRIMARY_KPI="On-Time Delivery Rate"
```

### Key Platform Capabilities
- **Strict Role-Based Access Control (RBAC):** Three distinct roles (`admin`, `operator`, `customer`) enforced at both HTTP middleware and Eloquent policy levels. Customers are strictly isolated to their own consignments across Web and REST APIs.
- **Append-Only Chronological Milestone Timeline:** Prevents retroactive event tampering with strict temporal progression validation (`ORDER_CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED`). Terminal status changes require explicit administrator override.
- **Deterministic ETA & Delay Engine:** Automatically calculates variance between `expected_arrival` and `estimated_arrival`, categorizing severity (`LOW` 0–6h, `MEDIUM` >6–24h, `HIGH` >24h) and evaluating platform tolerance thresholds.
- **Exception Lifecycle Management:** Formal incident reporting (`OPEN -> INVESTIGATING -> RESOLVED`) with resolution tracking, customer notifications, and automated milestone logging.
- **Interactive Geospatial Visualization:** High-performance Leaflet.js interactive maps for individual shipments and global fleet overview with OpenStreetMap ocean styling and coordinate bounding.
- **External API Integrations:** Fault-tolerant client adapters (`2s` timeout + 15-minute response cache) for Open-Meteo Geocoding (resolving seaports to coordinates) and Open-Meteo Live Marine Weather (air temperature, wind speed, weather conditions).
- **Executive Analytics & Operational Reports:** SQL-aggregated & cached Deep Indigo-Navy Glass dashboard metrics (Ocean Freight Total, International Export/Import, Domestic Nusantara corridors), Chart.js doughnut/bar charts, SLA compliance reporting, and streaming UTF-8 BOM CSV exports.
- **Headless REST API:** Complete Laravel Sanctum token-authenticated RESTful API with automated Postman Collection v2.1.

---

## 3. Technology Stack & External Services

| Layer | Technologies & Services |
|---|---|
| **Backend Framework** | Laravel 12 (PHP 8.2+) |
| **Authentication & Tokens** | Laravel Breeze & Laravel Sanctum |
| **Frontend & UI System** | Blade, Tailwind CSS v4, Alpine.js, Chart.js 4.4 |
| **Mapping & Geospatial** | Leaflet.js 1.9.4 & OpenStreetMap (OSM) Tiles |
| **External Weather API** | Open-Meteo Live Marine Weather Forecast API |
| **External Geocoding API** | Open-Meteo Geocoding API |
| **Database & ORM** | MySQL 8.0 with Eloquent ORM |
| **Build & Asset Bundler** | Vite 7.3 |
| **Testing & Quality** | PHPUnit 11 (82 Feature & Unit Tests, 842 Assertions) |

---

## 4. Layered Architecture Overview

SaniaTrace enforces strict separation of concerns through a six-tier architecture:
```
[ Web Browser (Blade + Tailwind) ]  <--->  [ REST API Client (Sanctum Bearer) ]
                          │                                   │
                          ▼                                   ▼
                  [ HTTP Routes (routes/web.php & routes/api.php) ]
                                          │
                                          ▼
                      [ Role & Authentication Middleware ]
                        (auth, auth:sanctum, role:admin,operator)
                                          │
                                          ▼
                         [ FormRequest Validation Layer ]
                        (StoreShipment, StoreTracking, etc.)
                                          │
                                          ▼
                        [ Controllers & Eloquent Policies ]
                      (ShipmentController, UserPolicy, etc.)
                                          │
                                          ▼
                                [ Service Layer ]
            ┌───────────────────┬───────────────────┬───────────────────┐
            ▼                   ▼                   ▼                   ▼
    [ ShipmentService ]  [ TrackingService ]  [ EtaService ]  [ ExceptionService ]
            │                   │                   │                   │
            └───────────────────┴───────────────────┴───────────────────┘
                                          │
                    ┌─────────────────────┴─────────────────────┐
                    ▼                                           ▼
         [ External API Adapters ]                     [ Eloquent Models ]
        (GeocodingService, WeatherService)             (9 Relational Tables)
                                                                │
                                                                ▼
                                                        [ MySQL Database ]
```

Detailed architectural blueprints and sequence flowcharts are available in [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

---

## 5. Local Installation & Setup Guide

### System Prerequisites
- PHP 8.2 or higher (with `pdo_mysql`, `curl`, `mbstring`, `openssl` extensions enabled)
- Composer 2.x
- Node.js 18+ and npm
- MySQL Server 8.0 or MariaDB 10.4+

### Step-by-Step Installation

1. **Clone the repository and enter directory:**
   ```bash
   git clone https://github.com/saniaa28/saniatrace.git
   cd saniatrace
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   ```

4. **Configure Environment File:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. **Configure Database Connection in `.env`:**
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Ensure the `cargotrace` database is created on your local MySQL server).*

6. **Run Database Migrations & Comprehensive Seeders:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *This populates the 9-table schema with global maritime shipping lines (Maersk Line, MSC, CMA CGM, Evergreen Marine, Hapag-Lloyd, ONE, etc.), international & Nusantara sea ports plus bonded port warehouses (`IDJKT`, `SGSIN`, `NLRTM`, `DEHAM`, `BEANR`, `IDSRG`, etc.), **22 ocean vessel consignments**, chronological voyage milestones, and operational exceptions.*

7. **Compile Frontend Assets:**
   ```bash
   npm run build
   ```

8. **Start the Local Development Server:**
   ```bash
   php artisan serve
   ```
   Access the web application at **`http://127.0.0.1:8000`**.

---

## 6. Pre-Seeded Demonstration Accounts

All pre-seeded test accounts use the standard password: **`password`**.

| Role | Email Address | Access Level & Scope |
|---|---|---|
| **System Administrator** | `admin@saniatrace.test` | Full system access: User management, master data CRUD, audit logs, shipment deletion, admin status override. |
| **Logistics Operator** | `operator@saniatrace.test` | Operations access: Shipment management, appending milestones, reporting and resolving exceptions, global map. |
| **Customer (Primary)** | `customer@saniatrace.test` | Customer portal: Scoped strictly to viewing and tracking own consignments (Nusantara Global Trading). |
| **Customer (Secondary)** | `customer2@saniatrace.test` | Customer portal: Scoped strictly to viewing and tracking own consignments (Apex Pacific Imports). |

*Note: For backward compatibility with earlier project evaluation scripts, `admin@cargotrace.test`, `operator@cargotrace.test`, `customer@cargotrace.test`, and `customer2@cargotrace.test` are also pre-seeded with identical passwords.*

---

## 7. Automated Testing & Verification

SaniaTrace features comprehensive automated test coverage covering database schema integrity, RBAC policies, deterministic delay engines, Leaflet map data feeds, and Sanctum REST API endpoints.

### Execute Automated Test Suite
```bash
php artisan test
```

### Test Suite Summary
```text
   PASS  Tests\Unit\ExampleTest
   PASS  Tests\Feature\Auth\AuthenticationTest (4)
   PASS  Tests\Feature\Auth\EmailVerificationTest (3)
   PASS  Tests\Feature\Auth\PasswordConfirmationTest (3)
   PASS  Tests\Feature\Auth\PasswordResetTest (4)
   PASS  Tests\Feature\Auth\PasswordUpdateTest (2)
   PASS  Tests\Feature\Auth\RegistrationTest (2)
   PASS  Tests\Feature\ExampleTest (1)
   PASS  Tests\Feature\FinalAuthAndRbacTest (4)
   PASS  Tests\Feature\FinalShipmentLifecycleAndEtaApiTest (6)
   PASS  Tests\Feature\GlobalFleetMapTest (6)
   PASS  Tests\Feature\PhaseFiveComprehensiveTest (8)
   PASS  Tests\Feature\PhaseFourMapAndExternalApiTest (8)
   PASS  Tests\Feature\PhaseOneSchemaAndAuthTest (4)
   PASS  Tests\Feature\PhaseThreeSaniaTraceBrandingAndPublicTrackingTest (7)
   PASS  Tests\Feature\PhaseThreeTrackingAndEtaEngineTest (4)
   PASS  Tests\Feature\PhaseTwoServiceAndPoliciesTest (6)
   PASS  Tests\Feature\ProfileTest (5)

  Tests:    82 passed (842 assertions)
  Duration: ~8 seconds
```

---

## 8. REST API & Postman Collection

SaniaTrace provides a complete Sanctum token-authenticated REST API. A ready-to-import Postman Collection v2.1 is located at:
📁 [`docs/SaniaTrace.postman_collection.json`](docs/SaniaTrace.postman_collection.json)

### Importing & Testing with Postman
1. Open **Postman** -> Click **Import** -> Select `docs/SaniaTrace.postman_collection.json`.
2. The collection variable `{{base_url}}` defaults to `http://127.0.0.1:8000`.
3. Execute **`1. Authentication -> Login (Admin)`** or **`Login (Customer)`**. The collection test script automatically extracts the `access_token` and sets `{{token}}` for all subsequent requests.
4. Execute protected shipment CRUD, milestone tracking, and exception management requests.

---

## 9. Platform Screenshots & Visual Interface

| Interface | Description | Preview |
|---|---|---|
| **Public Landing Page** | Global Maritime Vessel Visibility portal with instant live container tracking lookup. | ![Landing Page](docs/screenshots/01_landing_page.png) |
| **Public Tracking Result** | Real-time voyage milestone stepper, transshipment checkpoints, and ocean carrier details without leaking customer privacy. | ![Public Tracking](docs/screenshots/02_public_tracking.png) |
| **Dark Smoked Liquid Glass Login** | Interactive 3D tilt chamfered glass authentication card with parallel `800ms` feathered light-ripple transition. | ![Login Page](docs/screenshots/03_login_page.png) |
| **Operations Analytics Dashboard** | Deep Indigo-Navy glass dashboard featuring Ocean Freight, International, and Nusantara corridor breakdowns plus Chart.js metrics. | ![Dashboard](docs/screenshots/04_dashboard.png) |
| **Ocean Shipments Portal** | Filterable active container vessel manifests across maritime corridors and shipping lines. | ![Shipments Index](docs/screenshots/05_shipments_index.png) |
| **Shipment Show & Leaflet Map** | Interactive geospatial sea-route plotting, cached Open-Meteo marine weather telemetry, and chronological audit timeline. | ![Shipment Show](docs/screenshots/06_shipment_detail.png) |
| **Global Ocean Fleet Map** | Multi-vessel visibility across all 22 seeded international and Nusantara maritime routes with live filtering. | ![Global Fleet Map](docs/screenshots/07_global_fleet_map.png) |
| **Operational & SLA Reports** | Carrier reliability benchmarks, exception breakdown, and streaming UTF-8 BOM CSV export. | ![Reports](docs/screenshots/08_reports.png) |

---

## 10. Production Hosting (Railway) & Deployment Checklist

- **Live Railway Production URL:** [https://saniatrace-production.up.railway.app](https://saniatrace-production.up.railway.app) (auto-deploys from `main` branch using `railway.json` & `Dockerfile`).

When deploying SaniaTrace to a production Linux/VPS environment:

1. **Environment Configuration:**
   - Ensure `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
   - Generate secure app key: `php artisan key:generate --force`.
2. **Optimize Performance:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   npm run build
   ```
3. **Storage & Security Permissions:**
   - Run `php artisan storage:link`.
   - Set ownership and permissions: `chown -R www-data:www-data storage bootstrap/cache` and `chmod -R 775 storage bootstrap/cache`.
4. **Queue & Cron Workers:**
   - Configure Supervisor or systemd for asynchronous queued notification workers (`php artisan queue:work`).

---

## 11. Known Limitations & Future Work

- **Live Vessel AIS Telemetry:** Current geographic positioning is derived from the latest verified port or checkpoint tracking milestone. Future iterations can integrate live satellite AIS transponder feeds (e.g., MarineTraffic or Spire API).
- **Automated Weather Alerts:** Real-time push notifications when severe weather (e.g., Beaufort scale 8+ gales or monsoons) intersects a vessel's active voyage corridor.
- **Multi-Factor Authentication (MFA):** Implementation of Time-based One-Time Password (TOTP) authenticator app support for privileged administrator and operator accounts.

---

## 12. Attribution & Technical Credits

- **[Laravel Framework](https://laravel.com/)** by Taylor Otwell & the Laravel Team.
- **[Tailwind CSS](https://tailwindcss.com/)** by Adam Wathan & Tailwind Labs.
- **[Leaflet.js](https://leafletjs.com/)** by Volodymyr Agafonkin.
- **[OpenStreetMap](https://www.openstreetmap.org/)** &copy; OpenStreetMap contributors under ODbL.
- **[Open-Meteo](https://open-meteo.com/)** for open-access Marine Weather & Geocoding APIs.
- **[Chart.js](https://www.chartjs.org/)** for open-source responsive HTML5 charts.

---
&copy; 2026 **SaniaTrace** &bull; Global Shipment Visibility & Tracking Platform &bull; Web Programming 2 Final Project Deliverable
