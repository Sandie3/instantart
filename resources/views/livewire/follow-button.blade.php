<div>
	<button class="btn ms-2 {{ $isFollowing ? 'btn-neutral text-neutral-content hover:bg-accent hover:text-neutral' : 'btn-primary' }}" wire:click="toggleFollow">{{ $isFollowing ? 'Unfollow' : 'Follow' }}</button>
</div>