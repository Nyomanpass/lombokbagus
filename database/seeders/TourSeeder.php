<?php

namespace Database\Seeders;

use App\Models\Tour;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = [
            ['name' => 'Gili Signature Escape', 'slug' => 'gili-signature-escape', 'eyebrow' => 'Paling diminati', 'description' => 'Sehari penuh menjelajah spot terbaik Gili Trawangan, Meno, dan Air dengan ritme santai.', 'duration' => 'Full day · 8 jam', 'price' => 875000, 'rating' => 4.9, 'reviews_count' => 128, 'features' => ['Private boat', 'Snorkeling gear', 'Makan siang'], 'is_featured' => true],
            ['name' => 'Sunset & Island Life', 'slug' => 'sunset-island-life', 'eyebrow' => 'Golden hour', 'description' => 'Bersepeda menyusuri pulau, singgah di pantai sunyi, lalu menikmati sunset dari sisi barat Gili T.', 'duration' => 'Half day · 5 jam', 'price' => 525000, 'rating' => 4.8, 'reviews_count' => 86, 'features' => ['Sepeda', 'Local guide', 'Sunset picnic'], 'is_featured' => false],
            ['name' => 'Private Underwater Day', 'slug' => 'private-underwater-day', 'eyebrow' => 'Private trip', 'description' => 'Trip snorkeling privat ke turtle point, patung bawah laut, dan taman karang pilihan guide lokal.', 'duration' => '6 jam', 'price' => 1250000, 'rating' => 5.0, 'reviews_count' => 64, 'features' => ['Private glass boat', 'GoPro footage', '3 snorkeling spots'], 'is_featured' => false],
        ];

        foreach ($tours as $tour) {
            Tour::updateOrCreate(['slug' => $tour['slug']], $tour);
        }
    }
}
