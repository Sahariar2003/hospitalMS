<?php

/**
 * Hospital Management System Optimization Script
 * 
 * This script optimizes the application for production deployment
 */

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

echo "🚀 Optimizing Hospital Management System for Production...\n";

// Clear all caches
echo "🧹 Clearing caches...\n";
Artisan::call('cache:clear');
Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('view:clear');

// Optimize autoloader
echo "⚙️  Optimizing autoloader...\n";
shell_exec('composer dump-autoload --optimize --classmap-authoritative');

// Cache configuration and routes
echo "💾 Caching configuration and routes...\n";
Artisan::call('config:cache');
Artisan::call('route:cache');

// Optimize for production
echo "⚡ Optimizing application...\n";
Artisan::call('optimize');

// Create storage link if not exists
echo "🔗 Ensuring storage link exists...\n";
if (!File::exists(public_path('storage'))) {
    Artisan::call('storage:link');
}

// Set proper permissions
echo "🔒 Setting file permissions...\n";
$directories = [
    storage_path(),
    storage_path('app'),
    storage_path('framework'),
    storage_path('logs'),
    base_path('bootstrap/cache'),
];

foreach ($directories as $directory) {
    if (File::exists($directory)) {
        File::chmod($directory, 0755);
        File::chmodRecursive($directory, 0755, 0755);
    }
}

// Protect sensitive files
echo "🛡️  Securing sensitive files...\n";
$sensitiveFiles = [
    base_path('.env'),
    base_path('composer.json'),
    base_path('composer.lock'),
];

foreach ($sensitiveFiles as $file) {
    if (File::exists($file)) {
        File::chmod($file, 0600);
    }
}

// Health check
echo "🏥 Performing health check...\n";
try {
    Artisan::call('about');
    echo "✅ Application health check passed\n";
} catch (Exception $e) {
    echo "❌ Application health check failed: " . $e->getMessage() . "\n";
}

echo "\n🎉 Optimization completed successfully!\n";
echo "📝 Next steps:\n";
echo "   1. Configure your web server (Apache/Nginx)\n";
echo "   2. Set up SSL certificates\n";
echo "   3. Configure database backups\n";
echo "   4. Set up monitoring and logging\n";
echo "   5. Change default credentials after first login\n";
echo "\n🔑 Default Login: admin@hospital.com / admin123\n";
