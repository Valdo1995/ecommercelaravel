<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
      
        
        Product::create([
            'name' => 'Laptop ASUS Zenbook 14',
            'description' => 'Laptop ASUS Terbaru sangat ringan dan fleksibel saat bekerja.',
            'price' => 7000.00,
            'image' => 'asuszenbook14.jpg'
        ]);

        Product::create([
            'name' => 'Laptop ASUS tuf gaming f15',
            'description' => 'Laptop yang di desain cocok untuk para gamers atau programmer developer.',
            'price' => 9000.00,
            'image' => 'asustufgaming.jpg'
        ]);

        Product::create([
            'name' => 'Laptop Dell Latitude 5400 CORE i7',
            'description' => 'Dell simpel dan praktis saat anda bekerja.',
            'price' => 5000.00,
            'image' => 'delllatitude.jpg'
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S25',
            'description' => 'Samsung model terbaru ramping dan elegan sekali.',
            'price' => 1300.00,
            'image' => 'samsunggalaxys25.jpg'
        ]);

        Product::create([
            'name' => 'Iphone 16',
            'description' => 'Iphone 16 hadir dengan teknologi terbaru canggih dan terasa realistis.',
            'price' => 1800.00,
            'image' => 'iphone16.jpg'
        ]);

        Product::create([
            'name' => 'Canon EOS 850D',
            'description' => 'Kamera elegan dan kekinian dengan fitur lengkapn cocok untuk fotografer.',
            'price' => 1299.00,
            'image' => 'canon850D.jpg'
        ]);

        Product::create([
            'name' => 'Canon Mirrorless M200',
            'description' => 'Kamera Praktik Simpel dan Cocok Untuk Yang Suka Melakukan Vlog atau sebagai Vlogger.',
            'price' => 5950.00,
            'image' => 'mirorrlesscanonM20.jpg'
        ]);
    }
}
