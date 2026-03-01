# SwiftRoute Logistics - Domain-Driven Design

A modern logistics and route management system built with Laravel following Domain-Driven Design (DDD) principles. SwiftRoute provides comprehensive fleet management, intelligent route optimization, and distance calculation capabilities.

## 🎯 Overview

SwiftRoute Logistics is an enterprise-grade logistics management platform designed to handle complex routing scenarios, fleet operations, and driver management. Built with a focus on maintainability and scalability, the project uses Domain-Driven Design patterns to organize business logic into cohesive domains.

## 🏗️ Architecture

This project implements **Domain-Driven Design** with the following domain structure:

### Domains

- **Fleet Domain** (`app/Domains/Fleet/`)
    - Vehicle Management
    - Driver Management
    - Driver Shift Scheduling
    - Vehicle Assignment Tracking

- **Routing Domain** (`app/Domains/Routing/`)
    - Route Planning & Optimization
    - Route Location Management
    - Distance Calculations (Haversine formula)
    - Route Status Management

- **Identity Domain** (`app/Domains/Identity/`)
    - User Management & Authentication
    - Role-Based Access Control

- **External Services Domain** (`app/Domains/ExternalServices/`)
    - Third-party integrations
    - External API communication

## ✨ Key Features

### Route Management

- Create and manage delivery routes
- Multiple route statuses: Draft, Optimized, Active, Completed, Cancelled
- Route location sequencing with stop ordering
- Estimated and actual arrival timestamps

### Distance Calculation

- **Haversine Formula** implementation for accurate geographic distance calculations
- Automated distance computation between route locations
- Indexed and uniquely constrained calculation storage
- Scheduled task running every 10 minutes for continuous updates

### Fleet Management

- Vehicle registration and tracking
- Driver management with shift scheduling
- Vehicle-to-driver assignments with time-based tracking
- Fleet utilization monitoring

### Role-Based Access Control

- Comprehensive permission system (Spatie Laravel Permissions)
- Role management for different user types
- Fine-grained access control

## 🗄️ Database Schema

### Core Tables

- `routes` - Route definitions with vehicle and driver associations
- `route_locations` - Individual stops within a route with geographic coordinates
- `route_calculations` - Pre-calculated distances between location pairs
- `vehicles` - Fleet vehicle information
- `drivers` - Driver profiles and contact information
- `driver_shifts` - Driver work schedules
- `vehicle_assignments` - Vehicle-to-driver assignment tracking
- `users` - User accounts and authentication
- `roles` & `permissions` - RBAC configuration

### Relationships

```
Route
├── has many RouteLocations
├── belongs to Vehicle
├── belongs to Driver
└── has many RouteCalculations (via RouteLocations)

RouteLocation
├── belongs to Route
├── has many RouteCalculations (as location_1)
├── has many RouteCalculations (as location_2)

RouteCalculation
├── belongs to RouteLocation (as location_1)
└── belongs to RouteLocation (as location_2)

Vehicle
└── has many Routes
```

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & npm (for frontend assets)

### Installation

1. **Clone the repository**

    ```bash
    git clone <repository-url>
    cd swiftroute-logistics-ddd
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node dependencies**

    ```bash
    npm install
    ```

4. **Create environment configuration**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Configure database**

    ```bash
    # Update .env with your database credentials
    DB_CONNECTION=mariadb
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=swiftroute
    DB_USERNAME=root
    DB_PASSWORD=
    ```

6. **Run migrations and seeders**

    ```bash
    php artisan migrate
    php artisan db:seed
    ```

7. **Build frontend assets**
    ```bash
    npm run build
    ```

## 📋 Available Commands

### Database Operations

```bash
# Run all migrations
php artisan migrate

# Seed the database with test data
php artisan db:seed

# Rollback migrations
php artisan migrate:rollback
```

### Route Distance Calculation

```bash
# Calculate distances for all routes
php artisan route:calculate-distances

# Calculate distances for a specific route
php artisan route:calculate-distances --route-id=<uuid>

# Calculate from a specific location
php artisan route:calculate-distances --location-id=<uuid>

# Force recalculation of existing distances
php artisan route:calculate-distances --force
```

### Scheduled Tasks

Distance calculations are automatically scheduled to run every 10 minutes. To enable this, add the following cron job to your server:

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

### Development Server

```bash
# Start development server
php artisan serve

# Watch frontend assets for changes
npm run dev

# Build frontend for production
npm run build
```

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run tests with coverage report
php artisan test --coverage

# Run specific test suite
php artisan test tests/Feature/RouteTest.php
```

## 📦 Project Structure

```
app/
├── Console/
│   ├── Commands/
│   │   └── CalculateRouteDistances.php
│   └── Kernel.php
├── Domains/
│   ├── Commands/
│   ├── ExternalServices/
│   ├── Fleet/
│   │   ├── Commands/
│   │   ├── Models/
│   │   ├── Services/
│   │   └── ...
│   ├── Identity/
│   │   ├── Models/
│   │   └── ...
│   └── Routing/
│       ├── Commands/
│       ├── DTOs/
│       ├── Enums/
│       ├── Models/
│       ├── Services/
│       └── ...
├── Filament/
├── Http/
├── Models/
├── Providers/
└── View/

database/
├── factories/
│   ├── DriverFactory.php
│   ├── RouteFactory.php
│   ├── RouteLocationFactory.php
│   ├── VehicleFactory.php
│   └── ...
├── migrations/
├── seeders/
│   ├── RouteSeeder.php
│   ├── RouteLocationSeeder.php
│   └── ...

resources/
├── css/
├── js/
└── views/

tests/
├── Feature/
└── Unit/
```

## 🔑 Key Services

### DistanceCalculationService

Calculates distances between geographic coordinates using the Haversine formula.

```php
use App\Domains\Routing\Services\DistanceCalculationService;

$service = new DistanceCalculationService();
$distance = $service->calculateDistance(
	 $latitude1,
	 $longitude1,
	 $latitude2,
	 $longitude2
);
// Returns distance in kilometers
```

## 📊 Data Models

### Route

- `id` (UUID)
- `vehicle_id` (Foreign Key)
- `driver_id` (Foreign Key)
- `status` (Enum: draft, optimized, active, completed, cancelled)
- `optimized_at` (Timestamp)
- `total_distance` (Decimal)
- `total_duration` (Integer - seconds)

### RouteLocation

- `id` (UUID)
- `route_id` (Foreign Key)
- `stop_order` (Integer)
- `latitude` (Decimal 10,8)
- `longitude` (Decimal 10,8)
- `address` (String)
- `type` (Enum: pickup, delivery, refuel, depot)
- `arrival_estimated_at` (Timestamp)
- `arrival_actual_at` (Timestamp)

### RouteCalculation

- `id` (UUID)
- `route_location_1` (Foreign Key)
- `route_location_2` (Foreign Key)
- `distance` (Decimal - kilometers)
- Unique constraint on `(route_location_1, route_location_2)` pair

## 🔧 Configuration

Key configuration files:

- `.env` - Environment variables
- `config/app.php` - Application settings
- `config/database.php` - Database configuration
- `config/permission.php` - Role and permission settings

## 📝 Seeders

The project includes comprehensive seeders for testing:

- **RouteSeeder** - Creates routes with various statuses (draft, optimized, active, completed) along with locations
- **RouteLocationSeeder** - Ensures all routes have location data
- **DriverSeeder** - Generates test driver data
- **VehicleSeeder** - Creates vehicle fleet data
- **AdminUserSeeder** - Sets up admin user accounts

Run all seeders with:

```bash
php artisan db:seed
```

## 🛠️ Technologies

- **Framework**: Laravel 11
- **PHP**: 8.2+
- **Database**: MySQL/MariaDB
- **Admin Panel**: Filament PHP
- **Authentication**: Laravel Sanctum
- **Authorization**: Spatie Laravel Permissions
- **Frontend**: Tailwind CSS, Alpine.js
- **Build Tool**: Vite
- **Package Manager**: Composer, npm

## 📄 License

This project is proprietary and confidential. All rights reserved.

## 👥 Support

For issues and questions, please contact the development team or create an issue in the repository.

## 🔄 Version History

- **v1.0.0** (March 2026) - Initial release with route management, fleet management, and distance calculation features

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
