@extends('layouts.app')

@section('content')
<div class="flex justify-center">
	<div class="w-full max-w-[935px] flex flex-col justify-center">
		<div class="w-full max-h-[275px] h-[275px] flex flex-col">
			<div class="h-full relative" style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);" >
				<div class="hero-overlay"></div>
				<div class="hero-content text-neutral absolute bottom-0 left-5">
					<div class="max-w-sm">
						<div class="bg-base-200 p-2 max-h-[160px] w-[300px] grid grid-cols-3 grid-rows-3">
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
								<div class="">{{ '@' . $user->username }}</div>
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
		<div class="bg-base-300 flex flex-col p-2">
			<!-- TODO: Subscriptions -->
		</div>
		<div class="flex flex-col grid grid-cols-4">
			@if ($user->posts)
				@foreach ($user->posts as $post)
					<div class="w-full h-full bg-base-100 col-span-1">
						<figure><img src="{{ $post->b64image }}" alt="Post image" /></figure>
					</div>
				@endforeach
			@endif
		</div>
	</div>
</div>
@endsection