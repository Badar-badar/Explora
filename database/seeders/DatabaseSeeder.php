<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Mobile;
use App\Models\MobileImage;
use App\Models\Specification;
use App\Models\Article;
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

        foreach (\App\Support\MockData::specifications() as $spec) {
            Specification::firstOrCreate(['slug' => $spec['slug']], ['group' => $spec['group'], 'key' => $spec['key'], 'type' => $spec['type'], 'unit' => $spec['unit']]);
        }

        $this->call(AiPromptSeeder::class);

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
                'pros' => $phone['pros'], 'cons' => $phone['cons'],
            ]);
            $categoryIds = Category::whereIn('name', $phone['tags'])->pluck('id');
            $mobile->tags()->sync($categoryIds);
            $specValues = [];
            foreach ($phone['specs'] as $key => $value) {
                $spec = Specification::firstOrCreate(['slug' => str($key)->slug()], ['group' => 'Additional', 'key' => $key, 'type' => 'Text']);
                $specValues[$spec->id] = ['value' => $value];
            }
            $mobile->specifications()->sync($specValues);
            foreach ($phone['gallery'] as $position => $path) {
                MobileImage::updateOrCreate(['mobile_id' => $mobile->id, 'sort_order' => $position], ['path' => $path, 'is_primary' => $position === 0]);
            }
        }

        // User::factory(10)->create();

        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => 'password',
        ]);

        $editor = User::where('email', 'test@example.com')->first();
        foreach ([
            ['Best Gaming Phones of 2025', 'best-gaming-phones-2025', 'Gaming', 'High refresh-rate displays, top-tier chips, and cooling that lasts.', 'Full guide to the best gaming phones with benchmarks, thermal control, touch response, and buying advice.', 'photo-1580910051074-3eb694886505'],
            ['Best Camera Phones Right Now', 'best-camera-phones', 'Camera', 'From computational photography to periscope zooms.', 'We compare daylight detail, low-light consistency, portrait separation, video stabilization, and zoom range.', 'photo-1616348436168-de43ad0db179'],
            ['Best Phones Under 50,000', 'phones-under-50000', 'Budget', 'Value picks that punch above their price.', 'Balanced mid-range phones combine dependable performance, battery life, useful cameras, and strong value.', 'photo-1598327105666-5b89351aff97'],
            ['Phones With the Best Battery Life', 'battery-champions', 'Battery', 'Multi-day endurance without compromise.', 'We compare screen-on time, standby drain, charging speed, chipset efficiency, and real-world endurance.', 'photo-1585060544812-6b45742d762f'],
            ['Top Phones for Students', 'student-picks', 'Student', 'Reliable, affordable, and long-lasting.', 'Student picks balance battery life, storage, dependable cameras, and accessible pricing.', 'photo-1511707171634-5f897ff02aa9'],
            ['Best Business Phones', 'business-phones', 'Business', 'Security, productivity, and battery for the workday.', 'We focus on security updates, call quality, battery life, readability, and multitasking.', 'photo-1592750475338-74b7b21085ab'],
        ] as [$title, $slug, $category, $excerpt, $content, $cover]) {
            Article::updateOrCreate(['slug' => $slug], ['user_id' => $editor->id, 'title' => $title, 'category' => $category, 'excerpt' => $excerpt, 'content' => $content, 'cover_image' => "https://images.unsplash.com/{$cover}?auto=format&fit=crop&w=1200&h=700&q=80", 'status' => 'Active', 'published_at' => now()->subDays(3)]);
        }
    }
}
