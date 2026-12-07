<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'John Doe',
                'testimonial' => 'This product exceeded my expectations! Highly recommend it to everyone.',
            ],
            [
                'name' => 'Jane Smith',
                'testimonial' => 'Amazing quality and fast shipping. I will definitely buy again!',
            ],
            [
                'name' => 'Michael Johnson',
                'testimonial' => 'Customer service was excellent. They helped me with all my questions.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                ['testimonial' => $testimonial['testimonial']],
            );
        }
    }
}
