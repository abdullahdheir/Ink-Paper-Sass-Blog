<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * FeedController
 *
 * Handles AJAX requests for feed components (posts, tags, authors)
 * with CSRF protection via web routes
 */
class FeedController extends Controller
{
    /**
     * Get paginated posts for the feed
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function posts(Request $request)
    {
        $query = Article::withoutGlobalScope('owned_by_auth')
            ->published()
            ->with('category', 'tags', 'author');

        // Apply filter if provided
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'popular':
                    $query->orderByDesc('views_count');
                    break;
                case 'recent':
                    $query->latest();
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $posts = $query->paginate(10);

        return response()->json([
            'data' => $posts->items(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'per_page' => $posts->perPage(),
            'total' => $posts->total(),
        ]);
    }

    /**
     * Get paginated tags for the feed sidebar
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tags(Request $request)
    {
        $tags = Tag::withCount('articles')
            ->orderByDesc('articles_count')
            ->paginate(10);

        return response()->json([
            'data' => $tags->items(),
            'current_page' => $tags->currentPage(),
            'last_page' => $tags->lastPage(),
            'per_page' => $tags->perPage(),
            'total' => $tags->total(),
        ]);
    }

    /**
     * Get recommended authors for the feed sidebar
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function recommendedAuthors(Request $request)
    {
        $authors = User::authors()
            ->active()
            ->with('profile')
            ->withCount('publishedArticles')
            ->orderByDesc('published_articles_count')
            ->paginate(10);

        // Add is_following status if user is authenticated
        if (auth()->check()) {
            $authors->getCollection()->transform(function ($author) {
                $author->is_following = auth()->user()
                    ->following()
                    ->where('following_id', $author->id)
                    ->exists();
                return $author;
            });
        }

        return response()->json([
            'data' => $authors->items(),
            'current_page' => $authors->currentPage(),
            'last_page' => $authors->lastPage(),
            'per_page' => $authors->perPage(),
            'total' => $authors->total(),
        ]);
    }
}
