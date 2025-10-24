<div class="h-full flex flex-col min-h-0">
	<div class="px-2 overflow-y-auto flex-1 min-h-0">
		@foreach ($comments as $comment)
			<div class="chat {{ $comment->commenter_id === Auth::id() ? 'chat-end' : 'chat-start' }}">
				<div class="chat-image avatar">
					<div class="w-10 rounded-full">
						<img alt="Tailwind CSS chat bubble component"
							src="{{ $comment->user->pfp }}" />
					</div>
				</div>
				<div class="chat-header">
					{{ $comment->user->name }}
					<time class="text-xs opacity-50">{{ $comment->created_at_formatted }}</time>
				</div>
				<div class="chat-bubble">{{ $comment->comment_text }}</div>
			</div>
		@endforeach
	</div>
	<div id="commentBox" class="h-24 flex-shrink-0">
		<form class="h-24" wire:submit.prevent="submitComment">
			<textarea
				class="textarea w-full h-full resize-none border-0 border-t border-neutral/50 rounded-none focus:outline-none focus:ring-0"
				placeholder="Add a comment..."
				wire:model.defer="commentText"
				wire:keydown.enter.prevent="submitComment"
			></textarea>
		</form>
	</div>
</div>