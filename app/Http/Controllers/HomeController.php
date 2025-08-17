<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //Show on Home
    public function index()
    {
        $newsPosts = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'News'))
            ->latest()
            ->paginate(6);

        $careerPosts = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'Career'))
            ->latest()
            ->paginate(6);

        return inertia('Home', [
            'newsPosts' => $newsPosts,
            'careerPosts' => $careerPosts,
        ]);
    }


    //Pagination
    public function newsPage($page)
    {
        $posts = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'News'))
            ->latest()
            ->paginate(6, ['*'], 'page', $page);

        return response()->json($posts);
    }

    //Pagination
    public function careerPage($page)
    {
        $posts = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'Career'))
            ->latest()
            ->paginate(6, ['*'], 'page', $page);

        return response()->json($posts);
    }

    //Search
    public function search(Request $request)
    {
        $query = $request->q;

        $news = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'News'))
            ->where('post_title', 'like', "%$query%")
            ->latest()
            ->paginate(6);

        $career = Post::whereHas('category_post', fn($q) => $q->where('category_post_name', 'Career'))
            ->where('post_title', 'like', "%$query%")
            ->latest()
            ->paginate(6);

        return response()->json([
            'news' => $news,
            'career' => $career,
        ]);
    }
}
