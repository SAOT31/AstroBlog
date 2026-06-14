<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;

class TenantManager
{
    public static function getTenantDatabaseName($blogId)
    {
        return 'astroblog_tenant_' . $blogId;
    }

    public static function switchToTenant($blog)
    {
        $dbName = self::getTenantDatabaseName($blog->id);

        // Update config
        Config::set('database.connections.tenant.database', $dbName);

        // Purge Laravel's connection cache
        DB::purge('tenant');

        // Reconnect
        DB::reconnect('tenant');
    }

    public static function createTenantDatabase($blog)
    {
        $dbName = self::getTenantDatabaseName($blog->id);

        // Create the database in the main server
        DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Switch to this new tenant connection
        self::switchToTenant($blog);

        // Run migrations on the tenant connection
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
    }
}
