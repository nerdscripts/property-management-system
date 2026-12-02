# Authentication + 2FA scaffold

This commit adds a TOTP-based 2FA scaffold using PragmaRX Google2FA and Bootstrap UI.

Files added:
- app/Http/Controllers/Auth/TwoFactorController.php
- app/Http/Middleware/EnsureTwoFactorIsVerified.php
- routes/web.php (updates)
- resources/views/layouts/app.blade.php
- resources/views/auth/2fa/setup.blade.php
- resources/views/auth/2fa/verify.blade.php

Manual steps after pulling:
1. Require packages locally:
   composer require pragmarx/google2fa-laravel
   composer require spatie/laravel-activitylog
   composer require laravel/ui
   php artisan ui bootstrap --auth
   npm install && npm run dev
2. Publish & migrate activity log migrations if you use Spatie activitylog:
   php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
   php artisan migrate
3. Register the 2fa middleware in `app/Http/Kernel.php`:

    protected $routeMiddleware = [
        // ...
        '2fa' => \App\Http\Middleware\EnsureTwoFactorIsVerified::class,
    ];

4. Ensure the `users` table has the 2FA columns (two_factor_secret, two_factor_recovery_codes). If not, add a migration.

5. Configure APP_KEY and mail settings for login/registration flows.

6. Log in, visit /2fa/setup to enable 2FA.

