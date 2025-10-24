@extends('layouts.app')

@section('content')
<div class="flex justify-center">
	<div class="w-full max-w-[935px] flex flex-col justify-center">
		<div class="w-full max-h-[275px] h-[275px] flex flex-col">
			<div class="h-full relative" style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);" >
				<div class="hero-overlay"></div>
				<div class="hero-content text-neutral absolute bottom-0 left-5">
					<div class="max-w-sm">
						<div class="bg-base-100 p-2 max-h-[160px] w-[300px] grid grid-cols-3 grid-rows-3 rounded-xl">
							@if($user?->pfp)
								<div class="avatar row-span-2">
									<div class="rounded-full">
										<img src="{{ $user->pfp }}" />
									</div>
								</div>
							@else
								<div class="avatar avatar-placeholder row-span-2">
									<div class="bg-neutral text-neutral-content w-full rounded-full">
										<span>?</span>
									</div>
								</div>
							@endif
							<div class="col-span-2 row-span-2 flex flex-col ps-4">
								<div class="flex justify-between">
									<span>{{ '@' . $user->username }}</span>
									@if ( Auth::check() && Auth::id() !== $user->id )
										<livewire:follow-button :userId="$user->id" :key="'follow-button-'.$user->id" />
									@endif
								</div>
								<div class="">{{ $user->bio }}</div>
							</div>
							<div class="col-span-3 w-full flex justify-between items-center">
								<span>{{ $user->total_followers }} followers</span>
								<span>{{ $user->total_posts }} posts</span>
								<span>{{ $user->total_likes }} likes</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="flex flex-col">
			@if($user->subscriptions_enabled)
				<div class="bg-base-300 p-2">
					<livewire:subscribe-card />
				</div>
			 @endif
		</div>

		<div class="tabs p-0 bg-base-100">
			<input type="radio" name="my_tabs_6" class="tab" aria-label="Posts" checked="checked" />
			<div class="tab-content rounded-none bg-base-100">
				<div class="grid grid-cols-4">
					@if (!empty($user->posts) && count($user->posts) > 0)
						<div class="col-span-4 grid grid-cols-4 bg-base-100">
							@foreach ($user->posts as $post)
							<livewire:profile-post :post="$post" :key="'profile-post-'.$post->id" />
							@endforeach
						</div>
					@else
						<p class="text-center col-span-4">This user has no posts yet.</p>
					@endif
				</div>
			</div>

			<input type="radio" name="my_tabs_6" class="tab" aria-label="Likes" />
			<div class="tab-content rounded-none bg-base-100">
				<div class="grid grid-cols-4">
					@if (!empty($user->liked) && count($user->liked) > 0)
						<div class="col-span-4 grid grid-cols-4 bg-base-100">
							@foreach ($user->liked as $likedPost)
							<livewire:profile-post :post="$likedPost" :key="'liked-profile-post-'.$likedPost->id" />
							@endforeach
						</div>
					@else
						<p class="text-center col-span-4">This user has no likes yet.</p>
					@endif
				</div>
			</div>

			<input type="radio" name="my_tabs_6" class="tab" aria-label="Shares" />
			<div class="tab-content rounded-none bg-base-100">
				<div class="grid grid-cols-4">
					@if (!empty($user->shared) && count($user->shared) > 0)
						<div class="col-span-4 grid grid-cols-4 bg-base-100">
							@foreach ($user->shared as $sharedPost)
							<livewire:profile-post :post="$sharedPost" :key="'shared-profile-post-'.$sharedPost->id" />
							@endforeach
						</div>
					@else
						<p class="text-center col-span-4">This user has no shares yet.</p>
					@endif
				</div>
			</div>
		</div>

		<livewire:post-modal :post="$post" />
	</div>
	<script>
		window.addEventListener('refreshUserPosts', function(event) {
			console.log('event', event);
			const dataId = event.detail[0].id;
			console.log('data', dataId);
			console.log('Refreshing posts for user ID:', dataId);
			let profileUserId = @json($user->id);
			console.log('Current profile user ID:', profileUserId);
			if (window.Echo) {
				window.Echo.private(`profile.${dataId}`)
					.whisper('refreshUserPosts', { id: dataId });
			}
			document.getElementById('test-dispatch').innerText = 'Dispatched for user ID: ' + dataId;
			profileUserId === dataId ? location.reload() : null;
		});
	</script>
</div>
@endsection