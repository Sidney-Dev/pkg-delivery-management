# plusMove ERD

Below is the Entity–Relationship Diagram (ERD) reflecting the current Laravel models and database migrations. The diagram is expressed in Mermaid so it renders in many tools (including GitHub-compatible renderers that support Mermaid).

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : assigns
    ROLES ||--o{ ROLE_USER : assigned_to

    USERS ||--o{ ORDERS : places
    CITIES ||--o{ ORDERS : occurs_in

    ORDERS ||--o{ DELIVERIES : has
    DRIVERS ||--o{ DELIVERIES : assigned
    CITIES ||--o{ DELIVERIES : occurs_in

    DELIVERIES ||--o{ PACKAGES : includes
    USERS ||--o{ PACKAGES : owns
    CITIES ||--o{ PACKAGES : located_in

    USERS ||--|| DRIVERS : profile
    VEHICLES ||--o{ DRIVERS : used_by
    CITIES ||--o{ DRIVERS : current_city

    %% Note: driver_location_pings exists but currently has no explicit FK in migrations.

    USERS {
      bigint id PK
      string name
      string email
      timestamp email_verified_at
      string password
      rememberToken remember_token
      timestamps timestamps
    }

    ROLES {
      bigint id PK
      string name
      timestamps timestamps
    }

    ROLE_USER {
      bigint role_id FK
      bigint user_id FK
      PK (role_id, user_id)
    }

    VEHICLES {
      bigint id PK
      string reg_no UNIQUE
      timestamps timestamps
    }

    CITIES {
      bigint id PK
      string name
      timestamps timestamps
    }

    DRIVERS {
      bigint id PK
      bigint user_id FK
      string license_no
      bigint vehicle_id FK
      string status
      unsignedInteger current_load
      timestamp last_ping_at
      bigint current_city_id FK
      timestamps timestamps
    }

    ORDERS {
      bigint id PK
      string order_no UNIQUE
      bigint customer_id FK
      string pickup_address
      string dropoff_address
      bigint city_id FK
      enum status  // pending | in_progress | completed | cancelled
      timestamps timestamps
    }

    DELIVERIES {
      bigint id PK
      bigint order_id FK
      bigint assigned_driver_id FK
      enum status // pending | in_progress | completed | cancelled | scheduled
      timestamp scheduled_at
      timestamp started_at
      timestamp completed_at
      bigint city_id FK
      decimal pickup_lat(10,7)
      decimal pickup_lng(10,7)
      timestamps timestamps
      INDEX (city_id, status)
    }

    PACKAGES {
      bigint id PK
      bigint delivery_id FK
      string sku
      decimal weight(8,2)
      string dimensions
      enum status // pending | in_transit | delivered | returned
      string return_reason
      bigint customer_id FK
      bigint city_id FK
      timestamps timestamps
    }

    DRIVER_LOCATION_PINGS {
      bigint id PK
      decimal lat(10,7)
      decimal lng(10,7)
      decimal heading(6,2)
      decimal speed(8,2)
      timestamp occurred_at
      timestamps timestamps
      // Note: No driver_id FK currently defined in migration.
    }
```

Notes and relationships
- Users ↔ Roles: Many-to-many via role_user (User has many Roles; Role has many Users).
- Users → Drivers: One-to-one (a Driver profile belongs to exactly one User; a User may have one Driver profile).
- Vehicles → Drivers: One-to-many (a Vehicle can be associated with many Drivers over time; current linkage is driver.vehicle_id).
- Cities → Drivers: One-to-many via current_city_id (the driver’s current city).
- Users → Orders: One-to-many (customer places many orders).
- Cities → Orders: One-to-many (order belongs to a city).
- Orders → Deliveries: One-to-many (an order can have multiple delivery attempts/legs).
- Drivers → Deliveries: One-to-many (deliveries assigned to a driver via assigned_driver_id).
- Cities → Deliveries: One-to-many (delivery belongs to a city).
- Deliveries → Packages: One-to-many (a delivery can include multiple packages).
- Users → Packages: One-to-many (package has optional customer_id referencing users).
- Cities → Packages: One-to-many (package belongs to a city).
- Driver location pings: A standalone table in current migrations (no FK). If you intend to track pings per driver, consider adding driver_id FK.

Alignment with code
- Based on migrations under database/migrations dated 2025-08-15 and the Eloquent relationships defined in:
  - app/Models/User.php (roles, orders, packages, driver)
  - app/Models/Delivery.php (order, driver, city, packages)
  - app/Models/Driver.php (user, vehicle, city, deliveries)
  - app/Models/Package.php (delivery)
- OpenAPI docs (docs/openapi.yaml) sections for Package and Order schemas align with the fields shown above.

How to view
- Many IDEs and Git platforms render Mermaid automatically. If not, paste the diagram block into an online Mermaid editor to visualize the ERD.
