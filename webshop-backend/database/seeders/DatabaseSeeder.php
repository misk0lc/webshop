<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. ADMIN felhasználó létrehozása
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@webshop.com',
            'password' => Hash::make('password123'),
        ]);

        echo "✓ Admin user created (email: admin@webshop.com, password: password123)\n";

        // 2. KATEGÓRIÁK létrehozása
        $categories = [
            'Elektronika',
            'Ruházat',
            'Könyvek',
            'Sport',
            'Otthon és kert',
            'Élelmiszer',
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        echo "✓ Categories created\n";

        // 3. TERMÉKEK létrehozása
        $products = [
            ['name' => 'iPhone 15 Pro', 'description' => 'Legújabb Apple telefon', 'price' => 499990, 'stock' => 15, 'category_id' => 1, 'image_url' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=500'],
            ['name' => 'Samsung Galaxy S24', 'description' => 'Csúcs Android telefon', 'price' => 399990, 'stock' => 20, 'category_id' => 1, 'image_url' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=500'],
            ['name' => 'Dell XPS 15 Laptop', 'description' => 'Professzionális laptop', 'price' => 899990, 'stock' => 8, 'category_id' => 1, 'image_url' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=500'],
            ['name' => 'Nike Air Max', 'description' => 'Kényelmes sportcipő', 'price' => 35990, 'stock' => 50, 'category_id' => 2, 'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500'],
            ['name' => 'Adidas póló', 'description' => 'Sport póló', 'price' => 8990, 'stock' => 100, 'category_id' => 2, 'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'],
            ['name' => 'Harry Potter könyvcsomag', 'description' => 'Teljes sorozat', 'price' => 24990, 'stock' => 30, 'category_id' => 3, 'image_url' => 'https://images.unsplash.com/photo-1621351183012-e2f9972dd9bf?w=500'],
            ['name' => 'Focilabda', 'description' => 'Profi méretű focilabda', 'price' => 12990, 'stock' => 25, 'category_id' => 4, 'image_url' => 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=500'],
            ['name' => 'Kerti bútor szett', 'description' => '4 személyes kerti garnitúra', 'price' => 149990, 'stock' => 5, 'category_id' => 5, 'image_url' => 'https://images.unsplash.com/photo-1600210492493-0946911123ea?w=500'],
            
            // MORZSÁK - Élelmiszer kategória
            ['name' => 'Kekszmorzsá', 'description' => 'Házi készítésű kekszmorzsá süteményekhez, desszertekhez. Finom, ropogós, tökéletes alapanyag.', 'price' => 1290, 'stock' => 200, 'category_id' => 6, 'image_url' => 'http://localhost:4200/morzsa.jpg'],
            ['name' => 'Kenyérmorzsa', 'description' => 'Hagyományos kenyérmorzsa rántáshoz, bundázáshoz. Friss, ízletes, ropogós panírozáshoz.', 'price' => 890, 'stock' => 150, 'category_id' => 6, 'image_url' => 'https://images.unsplash.com/photo-1598373182133-52452f7691ef?w=500'],
            ['name' => 'Zsemlemorzsa', 'description' => 'Finom zsemlemorzsá klasszikus ételekhez. Tökéletes bécsi szelethez, rántott húsokhoz.', 'price' => 950, 'stock' => 180, 'category_id' => 6, 'image_url' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500'],
            ['name' => 'Panko morzsá', 'description' => 'Japán stílusú panko morzsa extra ropogós bevonathoz. Prémium minőség, éttermi szint.', 'price' => 1590, 'stock' => 120, 'category_id' => 6, 'image_url' => 'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=500'],
            ['name' => 'Gluténmentes morzsa', 'description' => 'Gluténmentes alternatíva mindenkinek. Egészséges, biztonságos, finom.', 'price' => 1890, 'stock' => 80, 'category_id' => 6, 'image_url' => 'https://images.unsplash.com/photo-1574448857443-dc1d7e9c4dad?w=500'],
            ['name' => 'Fűszeres morzsa', 'description' => 'Előfűszerezett morzsa különleges ízvilággal. Mediterrán fűszerek keveréke.', 'price' => 1490, 'stock' => 100, 'category_id' => 6, 'image_url' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?w=500'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        echo "✓ Products created\n";

        // 4. VÁSÁRLÓK létrehozása
        $customers = [
            ['name' => 'Kovács János', 'email' => 'kovacs.janos@email.com', 'city' => 'Budapest'],
            ['name' => 'Nagy Éva', 'email' => 'nagy.eva@email.com', 'city' => 'Debrecen'],
            ['name' => 'Szabó Péter', 'email' => 'szabo.peter@email.com', 'city' => 'Szeged'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        echo "✓ Customers created\n";

        // 5. MINTA RENDELÉSEK létrehozása
        // Rendelés 1
        $order1 = Order::create([
            'customer_id' => 1,
            'total_amount' => 508980,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 1,
            'quantity' => 1,
            'price' => 499990,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 5,
            'quantity' => 1,
            'price' => 8990,
        ]);

        Payment::create([
            'order_id' => $order1->id,
            'amount' => 508980,
            'payment_method' => 'card',
            'status' => 'completed',
        ]);

        Shipping::create([
            'order_id' => $order1->id,
            'address' => 'Budapest, Fő utca 12.',
            'city' => 'Budapest',
            'postal_code' => '1011',
            'status' => 'delivered',
        ]);

        // Rendelés 2
        $order2 = Order::create([
            'customer_id' => 2,
            'total_amount' => 24990,
            'status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => 6,
            'quantity' => 1,
            'price' => 24990,
        ]);

        Payment::create([
            'order_id' => $order2->id,
            'amount' => 24990,
            'payment_method' => 'transfer',
            'status' => 'completed',
        ]);

        Shipping::create([
            'order_id' => $order2->id,
            'address' => 'Debrecen, Kossuth tér 5.',
            'city' => 'Debrecen',
            'postal_code' => '4024',
            'status' => 'pending',
        ]);

        echo "✓ Orders created\n";
        echo "\n=== DATABASE SEEDED SUCCESSFULLY ===\n";
    }
}
