# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Application Overview

This is a **Laravel 12 + Filament 4 + Hexa Lite** starter kit (TALL stack) that serves as the foundation for building admin panel applications with role-based permissions. The application uses Turbocat's opinionated architecture patterns.

### Core Stack
- **Backend**: Laravel 12 (PHP 8.4)
- **Admin Panel**: Filament 4 (Server-Driven UI framework)
- **Permission System**: Hexa Lite v3 (role-based permissions)
- **Frontend**: Livewire 3, Alpine.js, Tailwind CSS v4
- **Testing**: Pest v4
- **Formatting**: Laravel Pint

## Development Commands

### Running the Application
```bash
# Full development environment (server, queue, logs, vite)
composer run dev

# Individual services
php artisan serve
npm run dev
php artisan queue:listen --tries=1
php artisan pail --timeout=0
```

### Building Frontend Assets
```bash
npm run build        # Production build
npm run dev          # Development mode with HMR
```

### Testing
```bash
composer test                                    # Run all tests
php artisan test                                 # Run all tests
php artisan test tests/Feature/ExampleTest.php   # Run specific file
php artisan test --filter=testName              # Run specific test
```

### Code Quality
```bash
vendor/bin/pint --dirty    # Format modified files (run before commits)
composer run sip           # IDE helper + Pint formatting
```

### Other Commands
```bash
composer run power-pr      # Generate PR descriptions
php artisan tinker         # REPL for debugging
```

## Architecture Patterns

### Filament Resource Organization

This codebase uses a **modularized Filament resource structure** that separates concerns into dedicated files:

```
app/Filament/Resources/
└── Users/
    ├── Pages/           # Page classes (List, Create, Edit)
    ├── Schemas/         # Form schemas (UserForm.php)
    ├── Tables/          # Table configurations (UsersTable.php)
    └── UserResource.php # Main resource with authorization & metadata
```

**Key points:**
- Form and table definitions are extracted to separate schema classes
- Each resource has a `configure()` method pattern (e.g., `UserForm::configure($schema)`)
- Resources call these configuration classes in their `form()` and `table()` methods

### Hexa Lite Permission Pattern

All Filament resources must implement Hexa Lite authorization:

1. **Add the trait**: `use HasHexaLite;`
2. **Define gates**: Implement `defineGates()` with permission keys like `resource.action`
3. **Define gate descriptions**: Implement `defineGateDescriptions()` for Hexa UI
4. **Authorization responses**: Implement Filament v4 authorization response methods:
   - `getViewAnyAuthorizationResponse()`
   - `getCreateAuthorizationResponse()`
   - `getEditAuthorizationResponse()`
   - `getDeleteAuthorizationResponse()`
   - `getDeleteAnyAuthorizationResponse()`

**Permission naming convention**: Use `resource.action` format (e.g., `user.index`, `user.create`, `user.update`, `user.delete`)

See `app/Filament/Resources/Users/UserResource.php` and `README.md` for complete implementation examples.

### Panel Access Control

The `User` model implements strict panel access control:
- Only users with the "Admin" role can access the Filament panel
- Checked via `canAccessPanel()` method in the User model
- This ignores Hexa's default "no role = superuser" behavior for panel access

### Multi-Factor Authentication

The application implements Filament's App-based MFA:
- Configured in `AdminPanelProvider` with 10 recovery codes
- User model implements MFA contracts: `HasAppAuthentication`, `HasAppAuthenticationRecovery`
- MFA secrets and recovery codes are encrypted in the database

### User Model Name Pattern

The User model uses split name fields:
- Database columns: `first_name`, `last_name`, `full_name`
- Implements `HasName` contract for Filament
- `getFilamentName()` returns `full_name`

## Project-Specific Guidelines

### Filament Panel Configuration

**Panel ID**: `admin` (path: `/admin`)

**Registered plugins:**
- HexaLite (must be registered before resource discovery for gate detection)

**Discovery paths:**
- Resources: `app/Filament/Resources`
- Pages: `app/Filament/Pages` and `app/Filament/Admin/Pages`
- Widgets: `app/Filament/Widgets`

**Branding:**
- Logo files: `public/images/TurboCat-white.svg`, `TurboCat-dark.svg`
- Primary color: `#2B97AA`
- Max content width: Full

### Database Conventions

- Default SQLite database at `database/database.sqlite`
- User table includes MFA columns and split name fields
- Migrations follow Laravel 12 structure with descriptive timestamps

### Frontend Structure

**View Organization:**
```
resources/views/
├── layouts/
│   └── app.blade.php          # Main layout with tracking codes support
├── partials/
│   ├── navigation.blade.php   # Site navigation
│   └── footer.blade.php       # Site footer
└── pages/
    └── home.blade.php         # Homepage
```

**Key Features:**
- **Layout System**: Main `app.blade.php` layout with meta tags, SEO support, and PWA manifest
- **Tracking Codes**: Automatic integration with `TrackingCode` model for analytics/scripts
  - Head position codes rendered in `<head>`
  - Body position codes rendered before `</body>`
- **Navigation**: Responsive navigation with mobile menu (Alpine.js)
- **Branding**: Uses TurboCat logos from `public/images/`
- **Primary Color**: `#2B97AA` (matches Filament admin panel)

**Controllers:**
- `HomeController`: Fetches active tracking codes and renders homepage
- All controllers should pass `trackingHeadCodes` and `trackingBodyCodes` to views

### Frontend Asset Structure

- Assets in `resources/js/app.js`
- Compiled to `public/js/` and `public/css/`
- Tailwind v4 (CSS-first configuration with `@import "tailwindcss"`)
- Filament assets pre-compiled in `public/js/filament/` and `public/css/filament/`

## IDE Configuration

The project includes IDE helper support:

```bash
composer run sip    # Regenerate IDE helper annotations for models
```

This updates PHPDoc annotations in models for better autocomplete and type hints.

## Important Notes

### Authorization Pattern
- **Always** check existing resources for authorization patterns before creating new ones
- Gate visibility checks (`.visible()`) are used in addition to authorization responses
- Navigation badges should respect permissions (check `user.index` before showing counts)

### Model PHPDoc
Models include comprehensive PHPDoc blocks generated by IDE Helper. These provide accurate type hints for properties, relationships, and query methods.

### Composer Scripts
The `composer.json` defines several custom scripts:
- `dev`: Runs concurrent development services (server, queue, logs, vite)
- `test`: Clears config cache and runs tests
- `sip`: Updates IDE helper and formats code
- `power-pr`: Generates PR descriptions using turbocat/power-pr

### Git Workflow
- Main branch: `main`
- Always run `vendor/bin/pint --dirty` before committing
- Use `composer run power-pr` for PR description generation

## Additional Resources

See `.github/copilot-instructions.md` for comprehensive Laravel Boost guidelines covering:
- PHP conventions (constructor promotion, type declarations)
- Filament v4 specific changes and best practices
- Laravel 12 structure and conventions
- Livewire v3 patterns
- Pest v4 testing (including browser tests)
- Tailwind CSS v4 usage
