<?php

use App\Http\Middleware\DemoReadOnlyMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SessionAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $isDemoMode = filter_var(
            $_SERVER['APP_DEMO_MODE'] ?? $_ENV['APP_DEMO_MODE'] ?? getenv('APP_DEMO_MODE') ?: false,
            FILTER_VALIDATE_BOOLEAN
        );

        if ($isDemoMode) {
            // Read-only demo quick-login buttons do not mutate database state.
            $middleware->validateCsrfTokens(except: [
                'demo-login/*',
            ]);
        }

        $middleware->web(append: [
            DemoReadOnlyMiddleware::class,
        ]);

        $middleware->api(append: [
            DemoReadOnlyMiddleware::class,
        ]);

        $middleware->alias([
            'session.auth' => SessionAuth::class,
            'role' => RoleMiddleware::class,
            'demo.readonly' => DemoReadOnlyMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();

// Redirect writable Laravel paths to /tmp on read-only serverless runtimes (e.g., Vercel).
$customStorage = $_SERVER['APP_STORAGE'] ?? $_ENV['APP_STORAGE'] ?? getenv('APP_STORAGE');
if (is_string($customStorage) && $customStorage !== '') {
    $directories = [
        $customStorage . '/app/private',
        $customStorage . '/app/public',
        $customStorage . '/fonts',
        $customStorage . '/framework/cache/data',
        $customStorage . '/framework/sessions',
        $customStorage . '/framework/views',
        $customStorage . '/logs',
        '/tmp/bootstrap/cache',
    ];

    foreach ($directories as $directory) {
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }
    }

    $app->useStoragePath($customStorage);
}

return $app;
