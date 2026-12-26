<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            UserSeeder::class,
            MenuSeeder::class,
            ContactDetailSeeder::class,
            BlogSeeder::class,
            BannerNewsSeeder::class,
            SeoSeeder::class,
            AeoSeeder::class,
            GeoSeeder::class,
            AioSeeder::class,
            LlmoSeeder::class,
            SxoSeeder::class,
            SchemaSeeder::class,
            RedirectSeeder::class,
        ]);

        // Demo enquiries/visits are skipped in production.
        if (! app()->isProduction()) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
