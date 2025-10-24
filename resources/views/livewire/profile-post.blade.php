<div class="w-full h-full bg-base-300 col-span-1 hover:cursor-pointer" wire:click="setModalPost({{ $post->id }})">
	<figure class="w-full h-full">
		<img class="object-cover w-full h-full" src="{{ $post->b64image }}" alt="Post image" />
	</figure>
</div>
