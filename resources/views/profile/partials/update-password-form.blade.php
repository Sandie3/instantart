<section>
    <header>
        <h2 class="text-lg font-medium text-neutral">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-neutral">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update', $user->id) }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

				<livewire:input label="Current Password" type="password" placeholder="••••••••" name="current_password" required class="mb-2"/>
				<livewire:input label="New Password" type="password" placeholder="••••••••" name="password" required class="mb-2"/>
				<livewire:input label="Confirm Password" type="password" placeholder="••••••••" name="password_confirmation" required class="mb-2"/>

        <div class="flex items-center gap-4">
					<button class="btn btn-primary">Save</button>
        </div>
    </form>
</section>
