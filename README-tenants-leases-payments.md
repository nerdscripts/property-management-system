# Tenants, Leases, Payments

This commit adds full controllers, requests, migrations and Blade views for Tenants, Leases and Payments.

Files added:
- database/migrations/2026_01_03_000100_create_tenants_table.php
- database/migrations/2026_01_03_000200_create_leases_table.php
- database/migrations/2026_01_03_000300_create_payments_table.php
- app/Models/Tenant.php
- app/Models/Lease.php
- app/Models/Payment.php
- app/Http/Requests/TenantRequest.php
- app/Http/Requests/LeaseRequest.php
- app/Http/Requests/PaymentRequest.php
- app/Http/Controllers/TenantController.php
- app/Http/Controllers/LeaseController.php
- app/Http/Controllers/PaymentController.php
- resources/views/tenants/*
- resources/views/leases/*
- resources/views/payments/*
- routes/web.php (updated to include resources)

After pulling:
1. Run migrations: `php artisan migrate`
2. Ensure units and properties tables exist (the leases migration expects units table). If not, create units migration or remove the unit FK temporarily.
3. Install required composer packages if not already present: `pragmarx/google2fa-laravel`, `spatie/laravel-activitylog`.
4. Seed or create data for units/properties to be able to create leases.

Notes:
- The templates are minimal Bootstrap 5 Blade views for quick CRUD. Add policies and validations as needed.
- SSN field uses Laravel's encrypted cast; ensure your Laravel version supports it and APP_KEY is set.
