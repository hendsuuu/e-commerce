<?php

namespace Database\Seeders;

use App\Models\Carousel;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Create placeholder images
        $this->createPlaceholderImages();

        // Create categories
        $categories = [
            'Elektronik', 'Fashion Pria', 'Fashion Wanita',
            'Makanan & Minuman', 'Kesehatan', 'Olahraga',
            'Hobi & Koleksi', 'Rumah Tangga',
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // Create products with real images
        $products = [
            ['name' => 'Wireless Earbuds Pro', 'category' => 'Elektronik', 'price' => 299000, 'discount' => 50000, 'stock' => 50, 'best_seller' => true, 'sold_count' => 320, 'description' => 'Wireless earbuds dengan kualitas suara premium, noise cancelling, dan battery life hingga 8 jam. Cocok untuk aktivitas sehari-hari.',
             'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12f032f55?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Smartwatch Sport Edition', 'category' => 'Elektronik', 'price' => 450000, 'discount' => null, 'stock' => 30, 'best_seller' => true, 'sold_count' => 210, 'description' => 'Smartwatch dengan fitur health monitoring, GPS tracking, dan water resistant. Tampilan AMOLED yang jernih.',
             'image' => 'https://images.unsplash.com/photo-1546868871-af0de0ae72be?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Portable Bluetooth Speaker', 'category' => 'Elektronik', 'price' => 189000, 'discount' => 20000, 'stock' => 45, 'best_seller' => false, 'sold_count' => 95, 'description' => 'Speaker portable dengan bass yang powerful dan desain compact. IPX7 waterproof.',
             'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600&h=600&fit=crop&q=80'],
            ['name' => 'USB-C Hub 7-in-1', 'category' => 'Elektronik', 'price' => 175000, 'discount' => null, 'stock' => 60, 'best_seller' => false, 'sold_count' => 78, 'description' => 'Hub USB-C dengan 7 port: HDMI 4K, USB 3.0, SD card, dan charging port.',
             'image' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Kaos Polos Premium Cotton', 'category' => 'Fashion Pria', 'price' => 89000, 'discount' => 10000, 'stock' => 200, 'best_seller' => true, 'sold_count' => 580, 'description' => 'Kaos polos dari bahan cotton combed 30s yang lembut dan adem.',
             'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Kemeja Flanel Kotak', 'category' => 'Fashion Pria', 'price' => 149000, 'discount' => null, 'stock' => 75, 'best_seller' => false, 'sold_count' => 120, 'description' => 'Kemeja flanel dengan motif kotak klasik.',
             'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Celana Chino Slim Fit', 'category' => 'Fashion Pria', 'price' => 199000, 'discount' => 30000, 'stock' => 80, 'best_seller' => true, 'sold_count' => 340, 'description' => 'Celana chino dengan potongan slim fit yang modern.',
             'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Dress Casual Floral', 'category' => 'Fashion Wanita', 'price' => 179000, 'discount' => 25000, 'stock' => 55, 'best_seller' => true, 'sold_count' => 290, 'description' => 'Dress casual dengan motif floral yang cantik.',
             'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Blouse Satin Elegant', 'category' => 'Fashion Wanita', 'price' => 159000, 'discount' => null, 'stock' => 40, 'best_seller' => false, 'sold_count' => 85, 'description' => 'Blouse satin dengan tampilan elegan.',
             'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Hijab Pashmina Premium', 'category' => 'Fashion Wanita', 'price' => 69000, 'discount' => 10000, 'stock' => 150, 'best_seller' => true, 'sold_count' => 450, 'description' => 'Hijab pashmina dari bahan voal premium.',
             'image' => 'https://images.unsplash.com/photo-1590073242678-70ee3fc28e8e?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Madu Hutan Murni 500ml', 'category' => 'Makanan & Minuman', 'price' => 95000, 'discount' => null, 'stock' => 35, 'best_seller' => false, 'sold_count' => 60, 'description' => 'Madu hutan murni tanpa campuran.',
             'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Granola Mix Premium', 'category' => 'Makanan & Minuman', 'price' => 55000, 'discount' => 5000, 'stock' => 90, 'best_seller' => false, 'sold_count' => 110, 'description' => 'Granola mix dengan oat, kacang almond, dan buah kering.',
             'image' => 'https://images.unsplash.com/photo-1490885578174-acda8905c2c6?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Vitamin C 1000mg', 'category' => 'Kesehatan', 'price' => 85000, 'discount' => null, 'stock' => 100, 'best_seller' => true, 'sold_count' => 380, 'description' => 'Suplemen vitamin C 1000mg untuk daya tahan tubuh.',
             'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Resistance Band Set', 'category' => 'Olahraga', 'price' => 125000, 'discount' => 15000, 'stock' => 70, 'best_seller' => false, 'sold_count' => 95, 'description' => 'Set resistance band dengan 5 level ketegangan.',
             'image' => 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Yoga Mat Premium 6mm', 'category' => 'Olahraga', 'price' => 165000, 'discount' => null, 'stock' => 40, 'best_seller' => false, 'sold_count' => 70, 'description' => 'Yoga mat premium anti slip.',
             'image' => 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Action Figure Collector', 'category' => 'Hobi & Koleksi', 'price' => 350000, 'discount' => 50000, 'stock' => 15, 'best_seller' => false, 'sold_count' => 25, 'description' => 'Action figure collector edition.',
             'image' => 'https://images.unsplash.com/photo-1608889825205-eebdb9fc5806?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Diffuser Aromaterapi', 'category' => 'Rumah Tangga', 'price' => 145000, 'discount' => 20000, 'stock' => 55, 'best_seller' => true, 'sold_count' => 200, 'description' => 'Diffuser 300ml dengan LED 7 warna.',
             'image' => 'https://images.unsplash.com/photo-1602928321679-560bb453f190?w=600&h=600&fit=crop&q=80'],
            ['name' => 'Organizer Serbaguna', 'category' => 'Rumah Tangga', 'price' => 79000, 'discount' => null, 'stock' => 80, 'best_seller' => false, 'sold_count' => 65, 'description' => 'Organizer serbaguna dengan sekat yang bisa diatur.',
             'image' => 'https://images.unsplash.com/photo-1597072689227-8882273e8f6a?w=600&h=600&fit=crop&q=80'],
        ];

        foreach ($products as $p) {
            $category = Category::where('name', $p['category'])->first();
            Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'price' => $p['price'],
                'discount' => $p['discount'],
                'stock' => $p['stock'],
                'description' => $p['description'],
                'category_id' => $category->id,
                'image' => $p['image'],
                'is_active' => true,
                'best_seller' => $p['best_seller'],
                'sold_count' => $p['sold_count'],
            ]);
        }

        // Create carousel items with real images
        $carouselItems = [
            ['title' => 'Flash Sale Minggu Ini', 'subtitle' => 'Diskon hingga 50% untuk produk pilihan', 'image' => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200&h=500&fit=crop&q=80', 'cta_text' => 'Belanja Sekarang', 'cta_link' => '/#products', 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Koleksi Terbaru', 'subtitle' => 'Temukan produk fashion terbaru untuk style kamu', 'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1200&h=500&fit=crop&q=80', 'cta_text' => 'Lihat Koleksi', 'cta_link' => '/#products', 'sort_order' => 2, 'is_active' => true],
            ['title' => 'Gratis Ongkir', 'subtitle' => 'Nikmati gratis ongkir untuk pembelian di atas Rp 100.000', 'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200&h=500&fit=crop&q=80', 'cta_text' => 'Mulai Belanja', 'cta_link' => '/#products', 'sort_order' => 3, 'is_active' => true],
        ];

        foreach ($carouselItems as $item) {
            Carousel::create($item);
        }
    }

    private function createPlaceholderImages(): void
    {
        Storage::disk('public')->makeDirectory('products');
        Storage::disk('public')->makeDirectory('carousels');

        $productSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><rect fill="#e2e8f0" width="600" height="600"/><text fill="#94a3b8" font-family="sans-serif" font-size="24" text-anchor="middle" x="300" y="310">Product Image</text></svg>';
        Storage::disk('public')->put('products/placeholder.jpg', $productSvg);

        $carouselSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="500" viewBox="0 0 1200 500"><defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:#6366f1"/><stop offset="100%" style="stop-color:#8b5cf6"/></linearGradient></defs><rect fill="url(#g)" width="1200" height="500"/><text fill="white" font-family="sans-serif" font-size="30" text-anchor="middle" x="600" y="260">Banner Image</text></svg>';
        Storage::disk('public')->put('carousels/placeholder.jpg', $carouselSvg);
    }
}
