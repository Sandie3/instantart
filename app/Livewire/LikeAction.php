<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\RelationLiked;
use App\Models\Posts;

class LikeAction extends Component
{
	public $post;
	public bool $liked = false;

	public function like()
	{
		$this->post->likes_count += 1;
		$this->post->save();
		RelationLiked::create([
			'liker_id' => auth()->id(),
			'post_id' => $this->post->id,
		]);

		$posts = Posts::with('user')->find($this->post->id);
		$posts->user->likes_received += 1;
		$posts->user->save();

		$this->liked = true;
	}

	public function unlike()
	{
		if ($this->post->likes_count > 0) {
			$this->post->likes_count -= 1;
			$this->post->save();
			RelationLiked::where('liker_id', auth()->id())
				->where('post_id', $this->post->id)
				->delete();
		}
		$posts = Posts::with('user')->find($this->post->id);
		if ($posts->user->likes_received > 0) {
			$posts->user->likes_received -= 1;
			$posts->user->save();
		}
		$this->liked = false;
	}

	public function toggleLike()
	{
		// If not authenticated, do nothing (or emit an event to prompt login)
		if (!auth()->check()) {
			return;
		}

		if ($this->liked) {
			$this->unlike();
		} else {
			$this->like();
		}
	}

	protected function computeLiked(): bool
	{
		if (!auth()->check()) {
			return false;
		}
		return RelationLiked::where('liker_id', auth()->id())
			->where('post_id', $this->post->id)
			->exists();
	}

	public function mount($post)
	{
		$this->post = $post;
		$this->liked = $this->computeLiked();
	}

	public function render()
	{
		return view('livewire.like-action');
	}
}
