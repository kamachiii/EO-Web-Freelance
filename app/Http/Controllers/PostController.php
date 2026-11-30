<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(config('site.features.blog'), 404);

        $posts = Post::published()->get();

        abort_if($posts->isEmpty(), 404);

        return view('posts.index', [
            'posts' => $posts,
            'seo' => config('site.seo.posts'),
        ]);
    }
}
