<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Posts;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
	public function index()
	{
		$posts = Posts::all()->sortByDesc('created_at');
		$posts = $posts->map(function ($post) {
			$post->user = User::find($post->user_id);
			return $post;
		});

		$users = User::inRandomOrder()->limit(5)->get();

		return view('dashboard', compact('posts', 'users'));
	}
}
