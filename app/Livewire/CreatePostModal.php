<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;

class CreatePostModal extends Component
{
	public function render()
	{
		return view('livewire.create-post-modal');
	}

	#On event from JS after post upload
	#[On('postUploaded')]
	public function postUploaded($user)
	{
		Log::info('Post uploaded by user:', [$user]);
		$this->dispatch('refreshUserPosts', ['id' => $user['id']]);
	}
}
