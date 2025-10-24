<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\RelationFollowing;
use App\Models\User;

class FollowButton extends Component
{
	public $userId;
	public bool $isFollowing = false;

	protected function followUser(): void
	{
		$userToFollow = User::find($this->userId);
		$currentUser = auth()->user();

		if ($userToFollow && $currentUser) {
			RelationFollowing::create([
				'follower_id' => $currentUser->id,
				'following_id' => $userToFollow->id,
			]);
			$userToFollow->followers_count += 1;
			$userToFollow->save();
			$this->isFollowing = true;
		}
	}

	protected function unfollowUser(): void
	{
		$userToUnfollow = User::find($this->userId);
		$currentUser = auth()->user();

		if ($userToUnfollow && $currentUser) {
			RelationFollowing::where('follower_id', $currentUser->id)
				->where('following_id', $userToUnfollow->id)
				->delete();
			$userToUnfollow->followers_count -= 1;
			$userToUnfollow->save();
			$this->isFollowing = false;
		}
	}

	protected function computeIsFollowing(): bool
	{
		$userToCheck = User::find($this->userId);
		$currentUser = auth()->user();

		if ($userToCheck && $currentUser) {
			return RelationFollowing::where('follower_id', $currentUser->id)
				->where('following_id', $userToCheck->id)
				->exists();
		}
		return false;
	}

	public function toggleFollow()
	{
		if (!auth()->check()) {
			return;
		}

		if ($this->isFollowing) {
			$this->unfollowUser();
		} else {
			$this->followUser();
		}

		$this->isFollowing = $this->computeIsFollowing();
	}

	public function mount($userId)
	{
		$this->userId = $userId;
		$this->isFollowing = $this->computeIsFollowing();
	}

	public function render()
	{
		return view('livewire.follow-button');
	}
}
