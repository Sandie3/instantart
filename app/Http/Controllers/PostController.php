<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
	public function createPost(Request $request)
	{

		Log::info('Create Post Request Data:', [$request->all()]);

		$request->validate([
			'b64image' => 'required|string',
			'description' => 'nullable|string|max:1000',
			'tags' => 'nullable|string|max:255',
			'visibility' => 'required|in:public,subscribers,private',
			'user_subscription_level' => 'nullable|string|max:100',
			'content_warning' => 'nullable|boolean',
		]);

		$user = User::find($request->user()->id);

		$post = Posts::create([
			'user_id' => $user->id,
			'b64image' => $request->b64image,
			'description' => $request->description,
			'tags' => $request->tags ?? null,
			'visibility' => $request->visibility ?? 'public',
			'user_subscription_level' => $request->user_subscription_level ?? null,
			'content_warning' => $request->content_warning ?? 0,
		]);

		$user->posts_count += 1;
		$user->save();

		return response()->json(['message' => 'Post created successfully', 'post' => $post], 201);
	}

	public function getAllPosts()
	{
		$posts = Posts::all();
		return response()->json(['posts' => $posts], 200);
	}
	
	public function getUserPosts(Request $request)
	{
		$posts = Posts::where('user_id', $request->user()->id)->orderByDesc('created_at')->get();
		return response()->json(['posts' => $posts], 200);
	}

	public function getPost($id)
	{
		$post = Posts::find($id);
		if (!$post) {
			return response()->json(['message' => 'Post not found'], 404);
		}
		return response()->json(['post' => $post], 200);
	}
}
