<div class="navbar bg-base-100 shadow-sm flex justify-between">
	<div class="">
		<a href="{{ route('home') }}" class="btn btn-ghost text-xl">InstantArt</a>
	</div>

	<input type="text" placeholder="Search" class="input input-bordered w-24 md:w-auto" />

	<div class="flex gap-2">
		<div class="flex gap-2">
			<div class="dropdown dropdown-end">

				<div class="flex items-center">
					<div class="bg-accent w-6 h-6 flex justify-center items-center rounded-lg text-neutral-content me-4">
						<span class="cursor-pointer" onclick="create_post_modal.showModal()">+</span>
					</div>
					<div class="me-4">{{ Auth::user()->name }}</div>

					@if(Auth::user()?->pfp)
					<div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
						<div class="w-10 rounded-full">
							<img alt="Tailwind CSS Navbar component" src="{{ Auth::user()->pfp }}" />
						</div>
					</div>
					@else
					<div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar avatar-placeholder">
						<div class="bg-neutral text-neutral-content w-10 rounded-full">
							<span>?</span>
						</div>
					</div>
					@endif
				</div>

				<ul tabindex="-1" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
					<li>
						<a href="{{ route('profile.viewProfile', Auth::user()->id) }}" class="justify-between">
							Profile
						</a>
					</li>
					<li><a href="{{ route('profile.edit', Auth::user()->id) }}">Settings</a></li>
					<li>

						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
						</form>
					</li>
				</ul>

			</div>
		</div>
	</div>

	<livewire:create-post-modal />

</div>