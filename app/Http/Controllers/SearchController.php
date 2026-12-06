<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResource
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:100'],
        ]);

        $term = trim($validated['q']);

        if ($term === '') {
            return ArticleResource::collection(collect());
        }

        $articles = Article::search($term)
            ->query(fn (Builder $query) => $query->with([
                'categories',
                'author',
                'review',
                'media',
            ])->where('status', ArticleStatus::PUBLISHED))
            ->orderBy('published_at', 'desc')
            ->take(20)
            ->get();

        return ArticleResource::collection($articles);
    }
}
