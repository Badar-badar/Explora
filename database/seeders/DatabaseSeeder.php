<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Mobile;
use App\Models\MobileImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor', 'Huawei', 'Nothing'] as $name) {
            Brand::firstOrCreate(['slug' => str($name)->slug()->toString()], ['name' => $name]);
        }
        foreach ([['Gaming', 'bi-controller'], ['Camera', 'bi-camera'], ['Battery', 'bi-battery-full'], ['Budget', 'bi-wallet2'], ['Premium', 'bi-gem'], ['Student', 'bi-mortarboard'], ['Business', 'bi-briefcase'], ['Flagship', 'bi-cpu']] as [$name, $icon]) {
            Category::firstOrCreate(['slug' => str($name)->slug()->toString()], ['name' => $name, 'icon' => $icon]);
        }

        foreach (\App\Support\MockData::mobileCatalog() as $phone) {
            $brand = Brand::where('name', $phone['brand'])->firstOrFail();
            $mobile = Mobile::updateOrCreate(['slug' => $phone['slug']], [
                'brand_id' => $brand->id, 'model' => $phone['model'], 'processor' => $phone['processor'],
                'gpu' => $phone['gpu'], 'operating_system' => $phone['os'], 'price' => $phone['price'],
                'old_price' => $phone['oldPrice'], 'currency' => $phone['currency'], 'status' => $phone['status'],
                'rating' => $phone['rating'], 'popularity' => $phone['popularity'], 'ram_gb' => $phone['ram'],
                'storage_gb' => $phone['storage'], 'battery_mah' => $phone['battery'], 'refresh_rate_hz' => $phone['refreshRate'],
                'rear_camera' => $phone['rearCamera'], 'front_camera' => $phone['frontCamera'], 'display_size' => $phone['displaySize'],
                'display_type' => $phone['displayType'], 'resolution' => $phone['resolution'], 'network' => $phone['network'],
                'build' => $phone['build'], 'weight_g' => $phone['weight'], 'colors' => $phone['colors'],
                'release_date' => str_contains($phone['releaseDate'], 'Q') ? null : $phone['releaseDate'],
                'sim_type' => $phone['simType'], 'warranty' => $phone['warranty'], 'charging_w' => $phone['charging'],
                'ai_summary' => $phone['aiSummary'], 'image' => $phone['image'], 'is_published' => true,
            ]);
            $categoryIds = Category::whereIn('name', $phone['tags'])->pluck('id');
            $mobile->tags()->sync($categoryIds);
            foreach ($phone['gallery'] as $position => $path) {
                MobileImage::updateOrCreate(['mobile_id' => $mobile->id, 'sort_order' => $position], ['path' => $path, 'is_primary' => $position === 0]);
            }
        }

        // User::factory(10)->create();

        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
