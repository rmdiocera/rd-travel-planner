<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Place;
use App\Models\PlaceImage;
use App\Services\UnsplashPhotoService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:fetch-place-photos')]
#[Description('Get place photos from Unsplash API')]
class FetchPlacePhotos extends Command
{
    public function handle(UnsplashPhotoService $photos): void
    {
        Place::whereDoesntHave('images')->each(function (Place $place) use ($photos) {
            $fetch_place_photos = $photos->fetchPlacePhotos($place);

            if (! $fetch_place_photos) {
                $this->error("Failed to fetch photos for place: ({$place->name})");
            }
        });

        $this->info('Fetched '.PlaceImage::count().' images from the API.');
    }
}
