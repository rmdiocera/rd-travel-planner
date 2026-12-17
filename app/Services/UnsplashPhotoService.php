<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Place;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UnsplashPhotoService
{
    public function __construct(
        private PendingRequest $http,
        private string $accessKey
    ) {}

    public function fetchPlacePhotos(Place $place): bool
    {
        $total_photos = 7;
        $get_images_response = $this->http
            ->withHeaders(['Authorization' => "Client-ID $this->accessKey"])
            ->get('https://api.unsplash.com/search/photos', [
                'query' => $place->name,
            ]);

        if ($get_images_response->failed()) {
            report("Unsplash fetch failed for place {$place->id}: {$get_images_response->status()}");

            return false;
        }

        if ($get_images_response->json()['total'] > 0) {
            if ($get_images_response->json()['total'] < 7) {
                $total_photos = $get_images_response->json()['total'];
            }

            for ($i = 0; $i < $total_photos; $i++) {
                $get_image_response = $this->http
                    ->get($get_images_response->json()['results'][$i]['urls']['regular']);

                $path = 'places/'.Str::random(40).'.jpg';
                if (! Storage::disk('images')->put($path, $get_image_response)) {
                    report("Saving photo failed for place {$place->id}: {$get_images_response->status()}");

                    return false;
                }

                $place->images()->create([
                    'path' => $path,
                ]);
            }
        }

        return true;
    }
}
