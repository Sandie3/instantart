<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use App\Models\RelationLiked;
use App\Models\RelationShared;
use App\Models\Posts;

class ProfileController extends Controller
{
	public function viewProfile(Request $request, $userId): View
	{
		$user = User::with('posts')->find($userId);
		$user->total_followers = $this->formatNumber($user->followers_count);
		$user->total_following = $this->formatNumber($user->following_count);
		$user->total_posts = $this->formatNumber($user->posts_count);
		$user->total_likes = $this->formatNumber($user->likes_received);
		$user->total_comments = $this->formatNumber($user->comments_received);
		$user->total_shares = $this->formatNumber($user->shares_received);
		$user->total_views = $this->formatNumber($user->profile_views);

		$liked = RelationLiked::where('liker_id', $user->id)->get();
		$likedPostIds = $liked->pluck('post_id')->toArray();

		$user->liked = Posts::whereIn('id', $likedPostIds)->get();

		$shared = RelationShared::where('sharer_id', $user->id)->get();
		$sharedPostIds = $shared->pluck('post_id')->toArray();

		$user->shared = Posts::whereIn('id', $sharedPostIds)->get();

		return view('profile.viewProfile', [
			'user' => $user
		]);
	}

	public function formatNumber($number)
	{
		if ($number >= 1000000) {
			return number_format($number / 1000000, 0) . 'M';
		} elseif ($number >= 1000) {
			return number_format($number / 1000, 0) . 'K';
		} else {
			return $number;
		}
	}

	/**
	 * Display the user's profile form.
	 */
	public function edit(Request $request, $userId): View
	{
		$user = User::find($userId);

		return view('profile.edit', [
			'user' => $user,
		]);
	}

	/**
	 * Update the user's profile information.
	 */
	public function update(ProfileUpdateRequest $request): RedirectResponse
	{
		$request->user()->fill($request->validated());

		if ($request->user()->isDirty('email')) {
			$request->user()->email_verified_at = null;
		}

		$request->user()->save();

		return Redirect::route('profile.edit', $request->user()->id)->with('status', 'profile-updated');
	}

	/**
	 * Delete the user's account.
	 */
	public function destroy(Request $request): RedirectResponse
	{
		$request->validateWithBag('userDeletion', [
			'password' => ['required', 'current_password'],
		]);

		$user = $request->user();

		Auth::logout();

		$user->delete();

		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return Redirect::to('/');
	}
}
