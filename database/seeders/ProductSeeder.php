<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Jackets',
                'name' => 'Arsenal Varsity Jacket',
                'image' => 'jaketarsenal-cutout.webp',
                'description' => 'A maroon wool varsity jacket from Arsenal\'s official merchandise collection. It features the Arsenal crest on the chest and "Est. 1886 Arsenal Football Club North London" embroidery. Cream sleeve stripes and ribbed cuffs complete its classic college look.',
            ],
            [
                'category' => 'Jackets',
                'name' => 'Ralph Lauren Long Sleeve Hoodie',
                'image' => 'ralph-lauren-hoodie.jpg',
                'description' => 'A navy zip-up hoodie from Polo Ralph Lauren with an all-over equestrian print in red, green, and orange. The design features the brand\'s signature polo player and saddle motifs, a drawstring hood, and ribbed cuffs and hem. A bold layering piece for casual days.',
            ],
            [
                'category' => 'Cosmetics',
                'name' => 'Lancôme Hypnôse Mascara',
                'image' => 'lancome-cutout.webp',
                'description' => 'Lancôme Hypnôse Serum-Infused Volumizing Mascara in an 8 ml tube. It builds full, sculpted volume while the serum formula helps care for your lashes. An authentic Lancôme product, bought first hand in the UK.',
            ],
            [
                'category' => 'Cosmetics',
                'name' => 'Rouge G Guerlain Paris',
                'image' => 'rouge-g-guerlain.jpg',
                'description' => 'The Rouge G Double Mirror Jewel Case from Guerlain Paris, presented in its white gift box with a gold-tone case covered in sparkling crystals. The case opens to reveal a double mirror and holds a refillable lipstick. A luxurious collector\'s piece for touch-ups on the go.',
            ],
            [
                'category' => 'Sandals',
                'name' => 'Linzi Embellished Sandals',
                'image' => 'sendal.jpg',
                'description' => 'Nude flat slider sandals from UK footwear brand Linzi. The crossover straps are covered in pearl and rhinestone details that catch the light. Comfortable for daily wear, yet dressy enough for special occasions.',
            ],
            [
                'category' => 'Bags',
                'name' => 'Anya Hindmarch Universal Bag',
                'image' => 'tas-cutout.webp',
                'description' => 'The Universal Bag from London designer Anya Hindmarch, shown in brown in two sizes. It has striped blue and cream handles and the brand\'s signature smiley-eyes logo. Made from recycled materials, it is a sturdy tote for shopping or travel.',
            ],
            [
                'category' => 'Tumblers',
                'name' => 'BrüMate Era Tumbler',
                'image' => 'tumbler-cutout.webp',
                'description' => 'An insulated BrüMate Era tumbler with a shimmering purple-blue finish. It comes with a straw lid and a comfortable handle for drinks on the go. Keeps your drinks cold or hot for hours.',
            ],
            [
                'category' => 'Bags',
                'name' => 'Ted Baker Burgundy',
                'image' => 'ted-baker-burgundy.jpg',
                'description' => 'A burgundy leather hobo bag from British label Ted Baker, shown in a soft, slouchy silhouette. It has a single shoulder strap, gold-tone hardware, and subtle plaque detailing on the front. Roomy enough for daily essentials, with a relaxed shape that sits comfortably under the arm.',
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->firstOrFail();

            $category->products()->updateOrCreate(
                ['name' => $product['name']],
                [
                    'image' => $product['image'],
                    'description' => $product['description'],
                ],
            );
        }
    }
}
