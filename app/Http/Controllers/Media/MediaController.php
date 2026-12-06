<?php

declare(strict_types=1);

namespace App\Http\Controllers\Media;

use App\Actions\ServePublicMediaAction;
use App\Http\Controllers\Controller;
use App\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function __invoke(Media $media): StreamedResponse
    {
        return ServePublicMediaAction::make($media);
    }
}
