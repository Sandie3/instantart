<dialog id="show_post_modal" class="modal" wire:ignore.self>
	<div class="w-11/12 max-w-5xl relative row-start-1 col-start-1">
		<form method="dialog" class="absolute right-2 top-2 w-5 h-5">
			<button class="w-5 h-5 hover:cursor-pointer {{ $post ? 'text-neutral' : 'text-neutral-content' }}">✕</button>
		</form>
		@if($post)
			<div class="w-full h-[90vh] max-h-[90vh] bg-base-100 grid grid-cols-3">
				<div class="col-span-2 h-[90vh] max-h-[90vh]">
					<div class="bg-base-300 flex justify-center w-full h-full">
						<figure class="w-auto h-full bg-base-300">
							<img class="object-cover w-auto h-full" src="{{ $post->b64image }}" alt="Post image" />
						</figure>
					</div>
				</div>
				<div class="col-span-1 flex flex-col h-full max-h-[90vh] min-h-0">
					<div class="border-b border-neutral/50">
						<div class="p-4 flex items-center">
							<div class="avatar w-12 h-12 me-4">
								<a href="{{ route('profile.viewProfile', $post->user->id) }}" class="rounded-full">
									<img class="rounded-full" src="{{ $post->user->pfp }}" />
								</a>
							</div>
							<div>
								<h2 class="text-lg font-bold mb-1">{{ $post->user->name }}</h2>
								<p class="text-neutral/70">{{ '@' . $post->user->username }}</p>
							</div>
						</div>
					</div>
					<livewire:comment-section :postId="$post->id" :key="'comment-section-'.$post->id" />
				</div>
			</div>
		@else
			<div class="bg-neutral p-4">
				<span class="text-neutral-content">Post failed to load...</span>
			</div>
		@endif
	</div>
	<form method="dialog" class="modal-backdrop">
		<button>close</button>
	</form>
</dialog>

<script>
		window.addEventListener('open-post-modal', () => {
			const dlg = document.getElementById('show_post_modal');
			if (dlg && typeof dlg.showModal === 'function') {
				// Defer to next tick to avoid handling the original click that triggered Livewire
				setTimeout(() => dlg.showModal());
			}
		});
</script>