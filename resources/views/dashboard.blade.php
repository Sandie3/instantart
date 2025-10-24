@extends('layouts.app')

@section('content')
<div class="flex justify-center">
	<div class="w-full max-w-[935px] flex flex-col justify-center">
		<div class="flex flex-col justify-center pt-8">
			@if ($users->isNotEmpty())
				@foreach ($users as $user)
					@php
						if ($user->id === Auth::id()) continue;
					@endphp
					<div class="mb-4 p-4 bg-base-100 rounded-lg flex">
						@if ($user?->pfp)
							<div class="avatar w-18 me-4">
								<a href="{{ route('profile.viewProfile', $user->id) }}" class="rounded-full">
									<img class="rounded-full" src="{{ $user->pfp }}" />
								</a>
							</div>
						@else
							<div class="avatar avatar-placeholder w-18">
								<div class="bg-neutral text-neutral-content rounded-full">
									<span>?</span>
								</div>
							</div>
						@endif
						<div>
							<h2 class="text-2xl font-bold mb-2">{{ $user->name }}</h2>
							<div class="flex gap-4">
								<p class="text-neutral/70">{{ '@' . $user->username }}</p>
								<p class="text-neutral/70">{{ $user->bio }}</p>
							</div>
						</div>
						<div class="ms-auto flex items-center">
							<livewire:follow-button :userId="$user->id" :key="'follow-button-'.$user->id" />
							<button class="btn btn-neutral ms-2">X</button>
						</div>
					</div>
				@endforeach
			@endif
		</div>
		<div class="flex flex-col justify-center pt-8">
			@if ($posts->isNotEmpty())
				@foreach ($posts as $post)
					<livewire:dashboard-post :post="$post" :key="'dashboard-post-'.$post->id" />
				@endforeach
			@endif
		</div>
	</div>
</div>
<livewire:post-modal :post="$post" />
@endsection
