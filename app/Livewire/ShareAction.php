<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\RelationShared;

class ShareAction extends Component
{
	public $post;
	public bool $shared = false;

	public function share()
	{
		$this->post->shares_count += 1;
		$this->post->save();
		RelationShared::create([
			'sharer_id' => auth()->id(),
			'post_id' => $this->post->id,
		]);

		$this->shared = true;
	}

	public function unShare()
	{
		if ($this->post->shares_count > 0) {
			$this->post->shares_count -= 1;
			$this->post->save();
			RelationShared::where('sharer_id', auth()->id())
				->where('post_id', $this->post->id)
				->delete();
		}
		$this->shared = false;
	}

	public function toggleShare()
	{
		if (!auth()->check()) {
			return;
		}

		if ($this->shared) {
			$this->unShare();
		} else {
			$this->share();
		}
	}

	protected function computeShared(): bool
	{
		if (!auth()->check()) {
			return false;
		}
		return RelationShared::where('sharer_id', auth()->id())
			->where('post_id', $this->post->id)
			->exists();
	}

	public function mount($post)
	{
		$this->post = $post;
		$this->shared = $this->computeShared();
	}

	public function render()
	{
		return view('livewire.share-action');
	}
}
