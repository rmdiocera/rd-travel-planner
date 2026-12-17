<?php

use App\Models\Place;
use App\Services\UnsplashPhotoService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

use function PHPUnit\Framework\assertCount;

it('creates image if response is successful and there are results', function () {
    Http::fake([
        '*' => Http::response([
            'total' => 2,
            'results' => [
                [
                    'urls' => [
                        'regular' => 'https://images.unsplash.com/photo-1703443371292-0d9081cc4787?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3wxMTU5NDQxfDB8MXxzZWFyY2h8MXx8TWVpamklMjBKaW5ndXxlbnwwfHx8fDE3OTc0MDcyNzl8MA&ixlib=rb-4.1.0&q=80&w=1080',
                    ],
                ],
                [
                    'urls' => [
                        'regular' => 'https://images.unsplash.com/photo-1622522287298-a73ac542da10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3wxMTU5NDQxfDB8MXxzZWFyY2h8Mnx8TWVpamklMjBKaW5ndXxlbnwwfHx8fDE3OTc0MDcyNzl8MA&ixlib=rb-4.1.0&q=80&w=1080',
                    ],
                ],
            ],
        ]),
    ]);

    $place = Place::factory()->create();

    app(UnsplashPhotoService::class)->fetchPlacePhotos($place);

    assertCount(2, $place->images);
});

it('does not create images when the request fails', function (int $status) {
    Http::fake([
        '*' => Http::response(['errors' => ['Something went wrong']], $status),
    ]);

    $place = Place::factory()->create();

    app(UnsplashPhotoService::class)->fetchPlacePhotos($place);

    assertCount(0, $place->images);
})->with([401, 429, 500]);

it('contains the correct Authorization header and query parameter', function () {
    $service = new UnsplashPhotoService(Http::timeout(5), 'fake-test-key');

    Http::fake([
        '*' => Http::response([
            'total' => 0,
            'results' => [],
        ]),
    ]);

    $place = Place::factory()->create(['name' => 'Boracay']);

    $service->fetchPlacePhotos($place);

    Http::assertSent(function (Request $request) {
        return $request->hasHeader('Authorization', 'Client-ID fake-test-key') &&
            str($request->url())->startsWith('https://api.unsplash.com/search/photos') &&
            $request['query'] == 'Boracay';
    });
});

it('doesn\'t create any photos for a place if there are no results', function () {
    Http::fake([
        '*' => Http::response([
            'total' => 0,
            'results' => [],
        ]),
    ]);

    $place = Place::factory()->create();

    app(UnsplashPhotoService::class)->fetchPlacePhotos($place);

    assertCount(0, $place->images);
});
