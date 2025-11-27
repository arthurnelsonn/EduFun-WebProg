<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Writer;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        // 1. Kategori (Wajib NIM Ganjil)
        $cat1 = Category::create(['name' => 'Data Science', 'slug' => 'data-science']);
        $cat2 = Category::create(['name' => 'Network Security', 'slug' => 'network-security']);

        // 2. Writers
        $w1 = Writer::create(['name' => 'Bea Bee', 'specialty' => 'Spesialis Data Science', 'image' => 'BeaBee.png']);
        $w2 = Writer::create(['name' => 'Brim Stun', 'specialty' => 'Spesialis Network Security', 'image' => 'BrimStun.png']);
        $w3 = Writer::create(['name' => 'Gobby Lin', 'specialty' => 'Spesialis Interactive Multimedia', 'image' => 'GobbyLin.png']);

        // 3. Articles (Dummy Data)
        // Artikel Data Science
        Article::create([
            'title' => 'Apa itu Machine Learning?',
            'slug' => 'apa-itu-machine-learning',
            'content' => 'Teknologi machine learning (ML) adalah mesin yang dikembangkan untuk bisa belajar dengan sendirinya... ' . $faker->realText(200),
            'image' => 'MachineLearning.jpg',
            'publish_date' => '2025-9-18',
            'category_id' => $cat1->id,
            'writer_id' => $w1->id,
        ]);
        
        Article::create([
            'title' => 'Mengenal Deep Learning',
            'slug' => 'mengenal-deep-learning',
            'content' => 'Deep learning merupakan subbidang machine learning yang algoritmanya terinspirasi dari struktur otak... ' . $faker->realText(200),
            'image' => 'DeepLearning.jpeg',
            'publish_date' => '2025-03-24',
            'category_id' => $cat1->id,
            'writer_id' => $w1->id,
        ]);

        // Artikel Network Security
        Article::create([
            'title' => 'Apa itu Network Security?',
            'slug' => 'apa-itu-network-security',
            'content' => 'Keamanan jaringan (network security) terdiri dari kebijakan dan praktik... ' . $faker->realText(200),
            'image' => 'NetworkSecurity.jpeg',
            'publish_date' => '2025-02-08',
            'category_id' => $cat2->id,
            'writer_id' => $w2->id,
        ]);
        
        // Tambahkan artikel dummy lain untuk pagination Popular
        for($i=0; $i<4; $i++){
             Article::create([
                'title' => $faker->sentence(),
                'slug' => $faker->slug(),
                'content' => $faker->paragraph(10),
                'image' => 'article_dummy.jpg',
                'publish_date' => '2024-05-15',
                'category_id' => $cat2->id,
                'writer_id' => $w2->id,
            ]);
        }
    }
}
