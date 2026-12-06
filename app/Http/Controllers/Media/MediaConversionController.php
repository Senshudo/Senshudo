<?php

declare(strict_types=1);

namespace App\Http\Controllers\Media;

use App\Actions\ServePublicMediaAction;
use App\Http\Controllers\Controller;
use App\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaConversionController extends Controller
{
    public function __invoke(Media $media, string $conversionName): StreamedResponse
    {
        return ServePublicMediaAction::make($media, $conversionName);
    }
}
