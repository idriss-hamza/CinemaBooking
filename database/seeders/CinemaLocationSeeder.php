<?php

namespace Database\Seeders;

use App\Models\CinemaLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CinemaLocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'FourCinema Tunis Centre',
                'address' => 'Avenue Habib Bourguiba, Tunis 1000',
                'city' => 'Tunis',
                'phone' => '+216 71 123 456',
                'description' => 'Our flagship location in the heart of Tunis. Featuring 8 state-of-the-art screens with the latest sound and projection technology.',
                'image' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=800',
                'latitude' => 36.8065,
                'longitude' => 10.1815,
            ],
            [
                'name' => 'FourCinema La Marsa',
                'address' => 'Corniche de La Marsa, La Marsa 2070',
                'city' => 'La Marsa',
                'phone' => '+216 71 234 567',
                'description' => 'A premium cinema experience by the sea. Enjoy movies in our luxurious theaters with reclining seats and premium sound systems.',
                'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=800',
                'latitude' => 36.8081,
                'longitude' => 10.3247,
            ],
            [
                'name' => 'FourCinema Sfax',
                'address' => 'Avenue Habib Bourguiba, Sfax 3000',
                'city' => 'Sfax',
                'phone' => '+216 74 345 678',
                'description' => 'Modern cinema complex in Sfax with 6 screens, including an IMAX theater. Perfect for the ultimate movie experience.',
                'image' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=800',
                'latitude' => 34.7406,
                'longitude' => 10.7600,
            ],
            [
                'name' => 'FourCinema Sousse',
                'address' => 'Centre Commercial Sousse City, Sousse 4000',
                'city' => 'Sousse',
                'phone' => '+216 73 456 789',
                'description' => 'Family-friendly cinema in the heart of Sousse. Features comfortable seating, snack bar, and the latest blockbusters.',
                'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=800',
                'latitude' => 35.8254,
                'longitude' => 10.6360,
            ],
        ];

        foreach ($locations as $location) {
            CinemaLocation::create($location);
        }
    }
}
