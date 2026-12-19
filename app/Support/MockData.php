<?php

namespace App\Support;

class MockData
{
    public static function mobileCatalog(): array
    {
        $images = [
            'photo-1592750475338-74b7b21085ab',
            'photo-1511707171634-5f897ff02aa9',
            'photo-1598327105666-5b89351aff97',
            'photo-1567581935884-3349723552ca',
            'photo-1580910051074-3eb694886505',
            'photo-1585060544812-6b45742d762f',
            'photo-1616348436168-de43ad0db179',
            'photo-1533228876829-65c94e7b5025',
            'photo-1574944985070-8f3ebc6b79d2',
            'photo-1546054454-aa26e2b734c7',
            'photo-1520923642038-b4259acecbd7',
            'photo-1512428559087-560fa5ceab42',
        ];

        $phones = [
            ['Apple', 'iPhone 15 Pro Max', 'Apple A17 Pro', 'Apple GPU', 'iOS 17', 459999, 499999, 'Latest', 4.9, 8, 256, 4441, 120, '48MP + 12MP + 12MP', '12MP TrueDepth', '6.7', 'LTPO Super Retina XDR OLED', '2796 x 1290', '5G', ['Premium', 'Camera'], 'Titanium frame, Ceramic back', 221, ['Black', 'Silver', 'Blue']],
            ['Samsung', 'Galaxy S24 Ultra', 'Snapdragon 8 Gen 3', 'Adreno 750', 'Android 14, One UI 6', 419999, 469999, 'Popular', 4.8, 12, 512, 5000, 120, '200MP + 12MP + 10MP', '12MP', '6.8', 'Dynamic AMOLED 2X', '3120 x 1440', '5G', ['Premium', 'Business'], 'Titanium frame, Glass back', 232, ['Phantom Black', 'Cream', 'Green']],
            ['Google Pixel', 'Pixel 8 Pro', 'Tensor G3', 'Mali-G715', 'Android 14 Pixel', 269999, 299999, 'Latest', 4.7, 12, 256, 5050, 120, '50MP + 48MP + 48MP', '10.5MP', '6.7', 'LTPO OLED', '2992 x 1344', '5G', ['Camera', 'Premium'], 'Aluminum frame, Glass back', 213, ['Obsidian', 'Bay', 'Porcelain']],
            ['OnePlus', '12', 'Snapdragon 8 Gen 3', 'Adreno 750', 'OxygenOS 14', 259999, 289999, 'Popular', 4.6, 16, 512, 5400, 120, '50MP + 64MP + 48MP', '32MP', '6.8', 'LTPO AMOLED', '3168 x 1440', '5G', ['Gaming', 'Battery'], 'Aluminum frame, Glass back', 220, ['Black', 'Green']],
            ['Xiaomi', '14 Pro', 'Snapdragon 8 Gen 3', 'Adreno 750', 'Android 14, HyperOS', 224999, 251999, 'Latest', 4.5, 12, 256, 4880, 120, '50MP + 50MP + 50MP', '32MP', '6.7', 'LTPO AMOLED', '3200 x 1440', '5G', ['Camera', 'Gaming'], 'Aluminum frame, Glass back', 223, ['Black', 'Silver']],
            ['Vivo', 'V30 Pro', 'Dimensity 8200', 'Mali-G610', 'Android 14, Funtouch 14', 159999, 179999, 'Latest', 4.4, 12, 256, 5000, 120, '50MP + 50MP + 50MP', '50MP', '6.8', 'AMOLED', '2800 x 1260', '5G', ['Camera', 'Student'], 'Glass front, Glass back', 188, ['Blue', 'Black']],
            ['Poco', 'X6 Pro', 'Dimensity 8300', 'Mali-G615', 'Android 14, HyperOS', 109999, 124999, 'Popular', 4.3, 12, 512, 5000, 120, '64MP + 8MP + 2MP', '16MP', '6.7', 'AMOLED', '2712 x 1220', '5G', ['Gaming', 'Budget'], 'Plastic frame, Vegan leather', 186, ['Yellow', 'Black']],
            ['Redmi', 'Note 13', 'Snapdragon 685', 'Adreno 610', 'Android 14, MIUI 15', 39999, 45999, 'Popular', 4.1, 8, 128, 5000, 120, '108MP + 8MP + 2MP', '16MP', '6.6', 'AMOLED', '2400 x 1080', '4G', ['Budget', 'Student'], 'Plastic body', 188, ['Graphite', 'Mint']],
            ['Realme', 'Narzo 70', 'Dimensity 7050', 'Mali-G68', 'Android 14, Realme UI 5', 36999, 41999, 'Latest', 4.0, 8, 128, 5000, 120, '50MP + 2MP', '16MP', '6.7', 'AMOLED', '2400 x 1080', '5G', ['Budget', 'Battery'], 'Plastic body', 188, ['Green', 'Gold']],
            ['Nothing', 'Phone (3)', 'Snapdragon 8s Gen 3', 'Adreno 735', 'Nothing OS 2.5', 189999, 209999, 'Upcoming', 4.6, 12, 256, 5000, 120, '50MP + 50MP', '32MP', '6.7', 'OLED', '2412 x 1080', '5G', ['Premium', 'Business'], 'Transparent glass back', 201, ['White', 'Black']],
            ['Samsung', 'Galaxy Z Flip6', 'Snapdragon 8 Gen 3', 'Adreno 750', 'Android 14, One UI 6', 339999, 369999, 'Upcoming', 4.5, 12, 256, 4000, 120, '50MP + 12MP', '10MP', '6.7', 'Foldable AMOLED', '2640 x 1080', '5G', ['Premium', 'Camera'], 'Armor aluminum frame', 187, ['Lavender', 'Graphite']],
            ['Apple', 'iPhone 16', 'Apple A18', 'Apple GPU', 'iOS 18', 329999, 359999, 'Upcoming', 4.7, 8, 256, 4500, 120, '48MP + 12MP', '12MP TrueDepth', '6.3', 'Super Retina XDR OLED', '2556 x 1179', '5G', ['Premium', 'Business'], 'Aluminum frame, Glass back', 180, ['Midnight', 'Starlight']],
        ];

        return array_map(function ($phone, $index) use ($images) {
            [$brand, $model, $processor, $gpu, $os, $price, $oldPrice, $status, $rating, $ram, $storage, $battery, $refreshRate, $rearCamera, $frontCamera, $displaySize, $displayType, $resolution, $network, $tags, $build, $weight, $colors] = $phone;
            $slug = self::slug("{$brand}-{$model}");
            $image = fn ($offset, $width = 600, $height = 800) => "https://images.unsplash.com/{$images[($index + $offset) % count($images)]}?auto=format&fit=crop&w={$width}&h={$height}&q=80";

            return compact('brand', 'model', 'slug', 'processor', 'gpu', 'os', 'price', 'oldPrice', 'status', 'rating', 'ram', 'storage', 'battery', 'refreshRate', 'rearCamera', 'frontCamera', 'displaySize', 'displayType', 'resolution', 'network', 'tags', 'build', 'weight', 'colors') + [
                'id' => (string) ($index + 1),
                'image' => $image(0),
                'gallery' => [$image(0, 800, 1000), $image(1, 800, 1000), $image(2, 800, 1000), $image(3, 800, 1000)],
                'currency' => 'PKR',
                'charging' => [18, 25, 33, 45, 67, 80, 100, 120][$index % 8],
                'releaseDate' => $status === 'Upcoming' ? '2026-Q1' : '2025-0' . (($index % 9) + 1) . '-15',
                'simType' => 'Dual SIM (Nano)',
                'warranty' => '1 year official',
                'popularity' => 60 + (($index * 7) % 40),
                'pros' => ['Bright display', 'Fast everyday performance', 'Solid build quality', 'Reliable battery life'],
                'cons' => ['No charger in box', 'Low-light photos can be better'],
                'aiSummary' => "{$brand} {$model} is a {$status} device with strong {$tags[0]} appeal, a {$displaySize}-inch {$displayType} display, and {$network} connectivity.",
                'specs' => [
                    'Dimensions' => '158.2 x 74.1 x 8.4 mm',
                    'In the box' => 'Handset, Cable, SIM tool, Documentation',
                    'Sensors' => 'Fingerprint, Face unlock, Accelerometer, Gyro',
                    'Bluetooth' => '5.3',
                    'Wi-Fi' => 'Wi-Fi 6E',
                    'USB' => 'Type-C',
                ],
            ];
        }, $phones, array_keys($phones));
    }

    public static function priceLabels(): array
    {
        return [
            'under-30000' => 'Mobiles Under 30,000',
            'under-50000' => 'Mobiles Under 50,000',
            'under-100000' => 'Mobiles Under 100,000',
            'premium' => 'Premium Mobiles',
            'best-value' => 'Best Value Mobiles',
        ];
    }

    public static function brandNames(): array
    {
        return [
            'Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme',
            'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor', 'Huawei', 'Nothing',
        ];
    }

    public static function specifications(): array
    {
        return collect([
            ['group' => 'Display', 'key' => 'Refresh rate', 'type' => 'Number', 'unit' => 'Hz'],
            ['group' => 'Display', 'key' => 'Resolution', 'type' => 'Text', 'unit' => ''],
            ['group' => 'Performance', 'key' => 'Processor', 'type' => 'Text', 'unit' => ''],
            ['group' => 'Performance', 'key' => 'RAM', 'type' => 'Number', 'unit' => 'GB'],
            ['group' => 'Camera', 'key' => 'Rear camera', 'type' => 'Text', 'unit' => 'MP'],
            ['group' => 'Battery', 'key' => 'Capacity', 'type' => 'Number', 'unit' => 'mAh'],
            ['group' => 'Battery', 'key' => 'Charging', 'type' => 'Number', 'unit' => 'W'],
            ['group' => 'Network', 'key' => '5G Support', 'type' => 'Boolean', 'unit' => ''],
        ])->map(fn ($row) => $row + ['slug' => self::slug("{$row['group']} {$row['key']}")])->all();
    }

    public static function blogs(): array
    {
        return collect([
            [
                'title' => 'Explora Launches New AI Feature',
                'category' => 'AI',
                'author' => 'Admin',
                'date' => '2h ago',
                'status' => 'Active',
                'excerpt' => 'We are excited to announce a new AI-powered search.',
                'cover' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=120&h=80&q=80',
            ],
            [
                'title' => 'Mobile Hub Review: Top Phones of 2025',
                'category' => 'Review',
                'author' => 'Tech Guru',
                'date' => '1d ago',
                'status' => 'Active',
                'excerpt' => 'A deep dive into the best smartphones released this year.',
                'cover' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=120&h=80&q=80',
            ],
            [
                'title' => 'Best Budget Phones Under 30k PKR',
                'category' => 'Budget',
                'author' => 'Admin',
                'date' => '3d ago',
                'status' => 'Draft',
                'excerpt' => 'Great value options for every budget-conscious buyer.',
                'cover' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=120&h=80&q=80',
            ],
        ])->map(fn ($blog) => $blog + ['slug' => self::slug($blog['title'])])->all();
    }

    public static function prompts(): array
    {
        return collect([
            ['text' => 'Best phone under 50,000', 'category' => 'Budget', 'uses' => 428],
            ['text' => 'Best gaming phone', 'category' => 'Gaming', 'uses' => 312],
            ['text' => 'Compare iPhone vs Samsung', 'category' => 'Compare', 'uses' => 289],
            ['text' => 'Best camera phone', 'category' => 'Camera', 'uses' => 264],
            ['text' => 'Phones with longest battery', 'category' => 'Battery', 'uses' => 198],
            ['text' => 'Flagship phones for 2026', 'category' => 'Flagship', 'uses' => 156],
        ])->map(fn ($prompt) => $prompt + ['slug' => self::slug($prompt['text'])])->all();
    }

    public static function users(): array
    {
        return [
            ['id' => 'u1', 'name' => 'Alia Khan', 'email' => 'alia@example.com', 'role' => 'Admin', 'status' => 'Active', 'joined' => '2024-11-01'],
            ['id' => 'u2', 'name' => 'Bilal Ahmed', 'email' => 'bilal@example.com', 'role' => 'Editor', 'status' => 'Active', 'joined' => '2025-02-14'],
            ['id' => 'u3', 'name' => 'Sara Malik', 'email' => 'sara@example.com', 'role' => 'User', 'status' => 'Pending', 'joined' => '2025-06-22'],
            ['id' => 'u4', 'name' => 'Hamza Iqbal', 'email' => 'hamza@example.com', 'role' => 'User', 'status' => 'Blocked', 'joined' => '2025-08-04'],
            ['id' => 'u5', 'name' => 'Ayesha Noor', 'email' => 'ayesha@example.com', 'role' => 'User', 'status' => 'Active', 'joined' => '2026-01-18'],
        ];
    }

    public static function findMobile(string $slug): ?array
    {
        return collect(self::mobileCatalog())->firstWhere('slug', $slug);
    }

    public static function findBrand(string $slug): ?string
    {
        return collect(self::brandNames())->first(fn ($name) => self::slug($name) === $slug);
    }

    public static function findSpecification(string $slug): ?array
    {
        return collect(self::specifications())->firstWhere('slug', $slug);
    }

    public static function findBlog(string $slug): ?array
    {
        return collect(self::blogs())->firstWhere('slug', $slug);
    }

    public static function findPrompt(string $slug): ?array
    {
        return collect(self::prompts())->firstWhere('slug', $slug);
    }

    public static function findUser(string $id): ?array
    {
        return collect(self::users())->firstWhere('id', $id);
    }

    private static function slug(string $value): string
    {
        return str($value)->slug()->toString();
    }
}
