<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostDetailController extends Controller
{
    public function __invoke(string $slug): View
    {
        abort_unless(config('site.features.blog'), 404);

        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('posts.show', [
            'post' => $post,
            'seo' => [
                'title' => $post->title.' | Artikel MR Global',
                'description' => $post->excerpt
                    ? str($post->excerpt)->squish()->limit(155)->toString()
                    : str($post->plainText())->limit(155)->toString(),
            ],
        ]);
    }
}
