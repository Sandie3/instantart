<section>
    <header>
        <h2 class="text-lg font-medium text-neutral">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-neutral">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update', $user->id) }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        

				<livewire:input label="Name" type="text" placeholder="Full name" name="name" :value="old('name', $user->name)" required />

        

				<livewire:input label="Email" type="email" placeholder="email@example.com" name="email" :value="old('email', $user->email)" required class="mb-2"/>

        <div class="flex items-center gap-4">
					<button class="btn btn-primary">Save</button>
        </div>
    </form>
</section>
