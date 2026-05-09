<?php
/**
 * BloodLink - InfinityFree Migration Helper
 * 
 * IMPORTANT: Delete this file AFTER running migrations!
 * Access: yourdomain.com/migrate_helper.php?secret=BLOODLINK_DEPLOY_2024
 */

define('LARAVEL_START', microtime(true));

$secret = $_GET['secret'] ?? '';
if ($secret !== 'BLOODLINK_DEPLOY_2024') {
    http_response_code(403);
    die('<h2 style="color:red">❌ Access Denied. Wrong secret key.</h2>');
}

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo '<pre style="background:#1a1a1a;color:#00ff00;padding:20px;font-family:monospace;">';
echo "🩸 BloodLink - Migration Helper\n";
echo "================================\n\n";

$action = $_GET['action'] ?? 'status';

switch ($action) {
    case 'migrate':
        echo "▶ Running: php artisan migrate --force\n\n";
        $kernel->call('migrate', ['--force' => true]);
        echo $kernel->output();
        echo "\n✅ Migrations complete!\n";
        break;

    case 'seed':
        echo "▶ Running: php artisan db:seed --force\n\n";
        $kernel->call('db:seed', ['--force' => true]);
        echo $kernel->output();
        echo "\n✅ Seeding complete!\n";
        break;

    case 'key':
        echo "▶ Running: php artisan key:generate --force\n\n";
        $kernel->call('key:generate', ['--force' => true]);
        echo $kernel->output();
        echo "\n✅ Key generated!\n";
        break;

    case 'storage':
        echo "▶ Running: php artisan storage:link\n\n";
        $kernel->call('storage:link');
        echo $kernel->output();
        echo "\n✅ Storage linked!\n";
        break;

    case 'cache_clear':
        echo "▶ Clearing all caches...\n\n";
        $kernel->call('config:clear');
        $kernel->call('cache:clear');
        $kernel->call('route:clear');
        $kernel->call('view:clear');
        echo "✅ All caches cleared!\n";
        break;

    default:
        echo "Available actions (add ?action=xxx to URL):\n\n";
        echo "  ?secret=BLOODLINK_DEPLOY_2024&action=key        → Generate APP_KEY\n";
        echo "  ?secret=BLOODLINK_DEPLOY_2024&action=migrate    → Run migrations\n";
        echo "  ?secret=BLOODLINK_DEPLOY_2024&action=seed       → Run seeders\n";
        echo "  ?secret=BLOODLINK_DEPLOY_2024&action=storage    → Link storage\n";
        echo "  ?secret=BLOODLINK_DEPLOY_2024&action=cache_clear → Clear caches\n\n";
        echo "⚠️  DELETE this file after deployment!\n";
}

echo '</pre>';
