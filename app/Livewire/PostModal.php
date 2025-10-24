<?php

namespace App\Livewire;

use Livewire\Component;

class PostModal extends Component
{
	public $post;
	protected $listeners = ['setPostInModal' => 'setPost'];

	public function setPost($postId)
	{
		$this->post = \App\Models\Posts::find($postId);
		// After setting state, open the modal (fires after DOM update)
		$this->dispatch('open-post-modal');
	}

	public function mount($post = null)
	{
		$this->post = $post;
	}

	public function render()
	{
		return view('livewire.post-modal');
	}
}
