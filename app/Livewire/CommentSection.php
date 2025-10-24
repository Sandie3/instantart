<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PostComments;
use Illuminate\Support\Facades\Auth;

class CommentSection extends Component
{
	public $postId;
	public string $commentText = '';
	protected $listeners = [
		'refresh-comments' => '$refresh',
		'comment-added' => 'handleCommentAdded',
	];

	public function submitComment(): void
	{
		if (!Auth::check()) {
			return; // Optionally: $this->dispatch('open-login');
		}

		$this->validate([
			'commentText' => ['required', 'string', 'max:1000'],
		]);

		$text = trim($this->commentText);
		if ($text === '') {
			return;
		}

		PostComments::create([
			'post_id' => $this->postId,
			'commenter_id' => Auth::id(),
			'comment_text' => $text,
		]);

		$this->reset('commentText');

	// Dispatch server events to this component so it can refresh
	$this->dispatch('comment-added', $this->postId)->self();
	$this->dispatch('refresh-comments')->self();
	}

	public function handleCommentAdded(int $postId): void
	{
		if ($postId === (int) $this->postId) {
			$this->dispatch('refresh-comments')->self();
		}
	}

	public function render()
	{
		$comments = PostComments::with('user')
			->where('post_id', $this->postId)
			->orderBy('created_at', 'asc')
			->get();

		$comments->each(function ($comment) {
			$created = $comment->created_at;
			if (! $created) {
				$comment->created_at_formatted = '';
				return;
			}

			if (method_exists($created, 'isToday') ? $created->isToday() : ($created >= now()->startOfDay())) {
				$comment->created_at_formatted = $created->format('H:i');
			} else {
				$comment->created_at_formatted = $created->format('d/m/Y');
			}
		});

		return view('livewire.comment-section', [
			'comments' => $comments,
		]);
	}
}
