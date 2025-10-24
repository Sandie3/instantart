<div class="mb-4 bg-base-100 rounded-lg flex flex-col">
	<div class="p-2 flex items-center">
		<div class="avatar w-12 h-12 me-4">
			<a href="{{ route('profile.viewProfile', $post->user->id) }}" class="rounded-full">
				<img class="rounded-full" src="{{ $post->user->pfp }}" />
			</a>
		</div>
	</div>
	<div class="bg-base-300 flex justify-center w-full">
		<figure class="w-auto bg-base-300">
			<img class="object-cover w-auto hover:cursor-pointer" src="{{ $post->b64image }}" alt="Post image" wire:click="setModalPost({{ $post->id }})" />
		</figure>
	</div>
	<div class="flex">
		<livewire:like-action :post="$post" :key="'like-action-' . $post->id" />
		<livewire:share-action :post="$post" />
		<div class="flex mx-2">
			<div class="w-6 me-2">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor"
					className="size-6">
					<path strokeLinecap="round" strokeLinejoin="round"
						d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
					<path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
				</svg>
			</div>
			<span>{{ $post->views_count }}</span>
		</div>
	</div>
</div>