<?php

use App\Models\Place;
use App\Services\UnsplashPhotoService;

it('calls the service for places without photos', function () {
    Place::factory()->count(2)->create();

    $this->mock(UnsplashPhotoService::class)
        ->shouldReceive('fetchPlacePhotos')
        ->twice();

    $this->artisan('app:fetch-place-photos');
});
