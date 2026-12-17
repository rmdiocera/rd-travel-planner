<?php

declare(strict_types=1);

use App\Models\Place;
use Database\Seeders\PlaceSeeder;

test('place seeder seeds at least 50 places', function () {
    $this->seed(PlaceSeeder::class);

    expect(Place::count())->toBeGreaterThanOrEqual(50);
});

test('place seeder includes the requested landmarks in their cities', function () {
    $this->seed(PlaceSeeder::class);

    $landmarks = [
        'Senso-ji' => 'Tokyo',
        'Tokyo Skytree' => 'Tokyo',
        'Meiji Jingu' => 'Tokyo',
        'Louvre Museum' => 'Paris',
        'Arc de Triomphe' => 'Paris',
        'Eiffel Tower' => 'Paris',
        'Binondo' => 'Manila',
        'Intramuros' => 'Manila',
        'Rizal Park' => 'Manila',
        'Big Ben' => 'London',
        'London Eye' => 'London',
        'Tower Bridge' => 'London',
    ];

    expect(Place::whereIn('name', array_keys($landmarks))->pluck('city', 'name')->all())
        ->toEqual($landmarks);
});

test('place seeder does not give seeded places fake phone numbers', function () {
    $this->seed(PlaceSeeder::class);

    expect(Place::whereNotNull('phone')->count())->toBe(0);
});
