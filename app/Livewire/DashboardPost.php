<?php

namespace App\Livewire;

use Livewire\Component;

class DashboardPost extends Component
{
	public $post;

	public function setModalPost($postId)
	{
		$this->post = \App\Models\Posts::find($postId);
		// Update the PostModal component with the selected post
		$this->dispatch('setPostInModal', $this->post->id);
	}
	
	public function render()
	{
		return view('livewire.dashboard-post', [
			'post' => $this->post,
		]);
	}
}
