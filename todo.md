src/Domain/Fleet: Logic for vehicles, weight limits, and driver shifts.

src/Domain/Routing: The "Brain"—contains the algorithms for calculating the most efficient path between coordinates.

src/Application/Commands: Orchestrates the process, e.g., OptimizeDailyRoutesHandler.php.

src/Infrastructure/ExternalServices: Integration with Google Maps API or OpenStreetMap for geocoding.

app/
├── Domain/
│ ├── Contact/
│ │ ├── Entities/
│ │ ├── ValueObjects/
│ │ ├── Services/
│ │ ├── Events/
│ │ └── Repositories/
│ ├── Interaction/
│ │ ├── Entities/
│ │ ├── ValueObjects/
│ │ ├── Services/
│ │ ├── Events/
│ │ └── Repositories/
├── Application/
│ ├── Contact/
│ │ ├── UseCases/
│ │ └── DTOs/
│ ├── Interaction/
│ │ ├── UseCases/
│ │ └── DTOs/
├── Infrastructure/
│ ├── Database/
│ │ ├── Eloquent/
│ │ └── Repositories/
│ ├── Http/
│ │ ├── Controllers/
│ │ ├── Requests/
│ │ └── Middleware/
│ ├── Console/
│ └── Providers/

Domain Management

php artisan make:domain {--name=}

Core Components

# Generate a Service class

php artisan make:service {--domain=} {--name=}

# Generate an Action class

php artisan make:action {--domain=} {--name=}

# Generate a DTO (Data Transfer Object) class

php artisan make:dto {--domain=} {--name=}

# Generate an Enum class

php artisan make:enum {--domain=} {--name=}

# Generate a Model class

php artisan make:model {--domain=} {--name=} {--with-resources=}

HTTP Layer

# Generate a Controller class

php artisan make:controller {--domain=} {--name=}

# Generate a Request class

php artisan make:request {--domain=} {--name=}

# Generate a Resource class

php artisan make:resource {--domain=} {--name=}

# Generate a Middleware class

php artisan make:middleware {--domain=} {--name=}

Business Logic & Validation

# Generate a Rule class

php artisan make:rule {--domain=} {--name=}

# Generate a Facade class

php artisan make:facade {--domain=} {--name=}

Events & Jobs

# Generate an Event class

php artisan make:event {--domain=} {--name=}

# Generate a Listener class

php artisan make:listener {--domain=} {--name=}

# Generate a Console Job class

php artisan make:console-job {--domain=} {--name=}

### Fleet

1. vehicles Table (The Assets)

This table defines the physical constraints that the Routing domain must respect.

    id (UUID): Use UUIDs to show you build for distributed/scalable systems.

    license_plate: Vital for driver manifests.

    make_model: Helps with identifying the vehicle size.

    max_weight_kg: Critical. The routing engine uses this to ensure a truck isn't assigned more cargo than it can carry.

    max_volume_m3: For bulky items (like bread or boxes) that aren't heavy but take up space.

    fuel_type: Useful for cost calculation (Diesel vs. Electric).

    status: (Enum: active, maintenance, retired). The engine should only "see" active vehicles.

2. drivers Table (The Personnel)

    id (UUID)

    full_name

    phone_number: For the automated "I'm arriving" SMS notifications.

    license_type: (e.g., Code B, Code C). Ensures a driver isn't assigned a vehicle they aren't legal to drive.

    home_base_location (Point/Lat-Long): This is where the route usually starts and ends.

3. driver_shifts Table (The Time Constraint)

The routing engine needs to know when a driver is available to work so it doesn't plan a 10-hour route for a 4-hour shift.

    driver_id (FK)

    start_time / end_time: The window for the route.

    break_duration_minutes: Required for legal compliance (mandatory 30-min breaks).

4. vehicle_assignments (The Link)

In a senior-level DB, you don't just put a driver_id in the vehicles table. You create a link, because tomorrow a different driver might use that same truck.

    vehicle_id (FK)

    driver_id (FK)

    assigned_at / unassigned_at

### Routing

routes

This represents the high-level journey (e.g., "Daily North Delivery").

    id: Primary Key.

    vehicle_id: Foreign Key to vehicles (nullable if not yet assigned).

    driver_id: Foreign Key to drivers (nullable).

    status: Enum (draft, optimized, active, completed, cancelled).

    optimized_at: Timestamp (when the algorithm last ran).

    total_distance: Decimal/Float (in km).

    total_duration: Integer (minutes).

route_locations (or waypoints)

This table is critical. It defines the sequence of stops.

    id: Primary Key.

    route_id: Foreign Key.

    stop_order: Integer (to handle the sequence: 1, 2, 3...).

    latitude & longitude: Decimal (10,8) for precision.

    address: String/Text.

    type: Enum (pickup, delivery, refuel, depot).

    arrival_estimated_at: Timestamp.

    arrival_actual_at:
