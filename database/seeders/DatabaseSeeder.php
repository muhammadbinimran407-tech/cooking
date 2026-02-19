<?php

namespace Database\Seeders;

use App\Models\Cook;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Cookimage;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      Cook::factory()->count(80)->create();
      Cookimage::factory()->count(200)->create();
$this->call([
    bestseeder::class,]);
       /**  Cook::factory()->create([
            'name' => 'Gordon Ramsay',
            'slug' => 'gordon-ramsay',
            'specialty' => 'British Cuisine',
            'bio' => 'Gordon Ramsay is a world-renowned chef known for his fiery personality and exceptional culinary skills.',
            'email' => 'gordon@ramsay.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A renowned chef with a fiery personality and exceptional culinary skills.',
            'Category' => 'British Cuisine',
            'ingredients'=>'salt and pepper',
            'id' => 1,
        ]);
        Cook::factory()->create([
            'name' => 'Jamie Oliver',
            'slug' => 'jamie-oliver',
            'specialty' => 'Italian Cuisine',
            'bio' => 'Jamie Oliver is a British chef and restaurateur known for his approachable cooking style and emphasis on fresh ingredients.',
            'email' => 'jamie@oliver.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A British chef known for his approachable cooking style and emphasis on fresh ingredients.',
            'Category' => 'Italian Cuisine',
            'id' => 2,
        ]);
        Cook::factory()->create([
            'name' => 'Alice Waters',
            'slug' => 'alice-waters',
            'specialty' => 'California Cuisine',
            'bio' => 'Alice Waters is an American chef and food activist, famous for her farm-to-table approach and founding the restaurant Chez Panisse.',
            'email' => 'alice@waters.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'An American chef known for her farm-to-table approach and founding the restaurant Chez Panisse.',
            'Category' => 'California Cuisine',
            'id' => 3,
        ]);

        Cook::factory()->create([
            'name' => 'Massimo Bottura',
            'slug' => 'massimo-bottura',
            'specialty' => 'Italian Cuisine',
            'bio' => 'Massimo Bottura is an Italian chef celebrated for his innovative approach to traditional Italian dishes and his three-Michelin-star restaurant, Osteria Francescana.',
            'email' => 'massimo@bottura.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'An Italian chef known for his innovative approach to traditional Italian dishes and his three-Michelin-star restaurant, Osteria Francescana.',
            'Category' => 'Italian Cuisine',

            'id' => 4,
        ]);
        Cook::factory()->create([
            'name' => 'Dominique Crenn',
            'slug' => 'dominique-crenn',
            'specialty' => 'French Cuisine',
            'bio' => 'Dominique Crenn is a French chef renowned for her artistic culinary creations and her restaurant Atelier Crenn in San Francisco.',
            'email' => 'dominique@crenn.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A French chef known for her artistic culinary creations and her restaurant Atelier Crenn in San Francisco.',
            'Category' => 'French Cuisine',
            'id' => 5,
        ]);
            Cook::factory()->create([
            'name' => 'René Redzepi',
            'slug' => 'rene-redzepi',
            'specialty' => 'Nordic Cuisine',
            'bio' => 'René Redzepi is a Danish chef famous for his work at Noma, a restaurant that has been repeatedly ranked as one of the best in the world.',            
            'email' => 'rene@redzepi.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A Danish chef known for his work at Noma, a restaurant that has been repeatedly ranked as one of the best in the world.',
            'Category' => 'Nordic Cuisine',
            'id' => 6,
        ]);
            Cook::factory()->create([
            'name' => 'Ferran Adrià',
            'slug' => 'ferran-adria',
            'specialty' => 'Spanish Cuisine',
            'bio' => 'Ferran Adrià is a Spanish chef known for his innovative approach to molecular gastronomy and his restaurant elBulli.',            
            'email' => 'ferran@adria.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A Spanish chef known for his innovative approach to molecular gastronomy and his restaurant elBulli.',
            'Category' => 'Spanish Cuisine',
            'id' => 7,
        ]);
        Cook::factory()->create([
            'name' => 'Heston Blumenthal',
            'slug' => 'heston-blumenthal',
            'specialty' => 'British Cuisine',
            'bio' => 'Heston Blumenthal is a British chef celebrated for his scientific approach to cooking and his three-Michelin-star restaurant, The Fat Duck.',
            'email' => 'heston@blumenthal.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A British chef known for his scientific approach to cooking and his three-Michelin-star restaurant, The Fat Duck.',
            'Category' => 'British Cuisine',
            'id' => 8,
        ]);
        Cook::factory()->create([
            'name' => 'Thomas Keller',
            'slug' => 'thomas-keller',
            'specialty' => 'American Cuisine',
            'bio' => 'Thomas Keller is an American chef renowned for his meticulous attention to detail and his restaurants The French Laundry and Per Se.',
            'email' => 'thomas@keller.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'An American chef known for his meticulous attention to detail and his restaurants The French Laundry and Per Se.',
            'Category' => 'American Cuisine',
            'id' => 9,
        ]);
            Cook::factory()->create([
            'name' => 'Ana Roš',
            'slug' => 'ana-ros',
            'specialty' => 'Slovenian Cuisine',
            'bio' => 'Ana Roš is a Slovenian chef acclaimed for her innovative use of local ingredients and her restaurant Hiša Franko.',
            'email' => 'ana@ros.com',
            'image_url' => 'https://images.pexels.com/photos/4958792/pexels-photo-4958792.jpeg?_gl=1*azf9av*_ga*OTMzNTk4MDUwLjE3Njk2ODIyNDI.*_ga_8JE65Q40S6*czE3Njk2ODIyNDIkbzEkZzEkdDE3Njk2ODIyNTkkajQzJGwwJGgw',
            'description' => 'A Slovenian chef known for her innovative use of local ingredients and her restaurant Hiša Franko.',
            'Category' => 'Slovenian Cuisine',
            'id' => 10,
        ]);
    }*/
        
}
}