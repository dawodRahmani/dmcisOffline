# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Commands

### Common Development Tasks
- **Start development server with all services**: `composer dev` - Runs Laravel server, queue worker, and Vite dev server concurrently
- **Build frontend assets**: `npm run build`
- **Development mode**: `npm run dev`
- **Run tests**: `php artisan test` or `./vendor/bin/pest`
- **Code formatting**: `./vendor/bin/pint` (Laravel Pint)
- **Database migrations**: `php artisan migrate`
- **Database seeding**: `php artisan db:seed`
- **Clear application cache**: `php artisan cache:clear`
- **Generate application key**: `php artisan key:generate`

### Testing
- **Run all tests**: `php artisan test`
- **Run specific test suite**: `php artisan test --testsuite=Feature` or `php artisan test --testsuite=Unit`
- **Run tests with coverage**: `php artisan test --coverage`
- Tests use Pest framework with SQLite in-memory database

## Architecture Overview

This is a Laravel-based Dental Clinic Management Information System (DCMIS) with the following key characteristics:

### Technology Stack
- **Backend**: Laravel 12.x with PHP 8.2+
- **Frontend**: Livewire 3.x for reactive components + Tailwind CSS
- **Authentication**: Laravel Jetstream (Livewire stack)
- **Database**: Uses Laravel migrations and Eloquent ORM
- **Additional**: Spatie Laravel Permission for role-based access control

### Core Modules
- **Patient Management**: Complete patient records, medical history, files
- **Appointment System**: Booking, scheduling, and management
- **Treatment Plans**: Creating and tracking treatment plans with items
- **Laboratory Management**: Lab orders, services, and payments
- **Financial**: Payment tracking, expenses, invoicing (including thermal printing)
- **User Management**: Role-based permissions and access control
- **Backup/Restore**: System backup functionality

### Key Models & Relationships
- `Patient` - Central entity with relationships to appointments, treatments, payments
- `Appointment` - Links patients with services and follow-ups
- `TreatementPlan` & `TreatementPlanItem` - Treatment planning system
- `Laboratory` & `LabService` & `LabOrder` - Laboratory management
- `Payment` & `PaymentItem` - Financial tracking
- `User` with role-based permissions via Spatie/Permission

### Livewire Components Structure
- **Admin Components**: Located in `app/Livewire/Admin/` for administrative functions
- **Patient Components**: Patient-specific functionality like `PatientShow`, `PatientFiles`
- **Specialized Components**: `AppointmentBooking`, `TreatementPlan`, `BackupRestore`

### Multi-language Support
- Supports English (en), Farsi/Persian (fa), and Pashto (pa)
- Uses Shamsi (Persian) calendar integration with custom date picker
- Locale switching middleware configured

### File Structure Notes
- Views follow Laravel conventions with Livewire-specific templates in `resources/views/livewire/`
- Custom CSS includes Persian date picker styling
- Assets managed through Vite with Tailwind CSS compilation
- Patient files and logos stored in Laravel storage with proper linking

### Database
- Uses comprehensive migration system with soft deletes on users
- Includes factories and seeders for development data
- Backup system integrated for data protection

When working with this codebase:
1. Follow Laravel best practices and naming conventions
2. Use Livewire components for dynamic UI interactions
3. Leverage existing permission system for access control
4. Consider multi-language support when adding new features
5. Use existing models and relationships rather than creating duplicates
6. Follow the established pattern for admin vs. regular user interfaces