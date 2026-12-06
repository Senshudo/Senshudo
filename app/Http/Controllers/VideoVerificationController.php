<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgeVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class VideoVerificationController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        $video = $request->query('vid');

        abort_if($video !== null && ! $this->videoIdIsValid($video), 404);

        if (is_string($video) && $request->cookie('ageVerified') === 'true') {
            return to_route('video_verification.show', ['video' => $video]);
        }

        return inertia('embed/age-verification', [
            'video' => $video,
        ]);
    }

    public function store(AgeVerificationRequest $request): RedirectResponse
    {
        abort_if(! $request->has('video'), 404, 'No video ID provided');

        return to_route('video_verification.show', ['video' => $request->input('video')])
            ->withCookie(cookie('ageVerified', 'true', 10080));
    }

    public function show(Request $request, string $video): Response|RedirectResponse
    {
        if ($request->cookie('ageVerified') !== 'true') {
            return to_route('video_verification.index', ['vid' => $video]);
        }

        return inertia('embed/video', [
            'video' => $video,
        ]);
    }

    private function videoIdIsValid(mixed $video): bool
    {
        return is_string($video) && preg_match('/\A'.AgeVerificationRequest::VIDEO_ID_PATTERN.'\z/', $video) === 1;
    }
}
