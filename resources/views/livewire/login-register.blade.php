<div>
	<style>
		.tab {
			width: 50%;
		}

		.tab:before {
			width: 100%;
			left: unset;
		}
	</style>
	<div class="tabs tabs-border tabs-xl">
		<input type="radio" name="my_tabs_2" class="tab" aria-label="Login" checked="checked" />
		<div class="tab-content bg-base-100">
			<fieldset class="fieldset p-4">
				<form method="POST" action="{{ route('login') }}">
					@csrf

					<livewire:input label="Your email" type="email" placeholder="email@example.com" name="email" :value="old('email')" class="mb-2" />

					<livewire:input label="Your password" type="password" placeholder="••••••••" name="password" class="mb-4" />

					 <div class="flex items-center justify-between">
						<label for="remember_me" class="inline-flex items-center">
							<input id="remember_me" type="checkbox"
								class="rounded-sm dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-xs focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
								name="remember">
							<span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
						</label>

					
						@if (Route::has('password.request'))
							<a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
								href="{{ route('password.request') }}">
								{{ __('Forgot your password?') }}
							</a>
						@endif
					</div>
					<div class="flex w-full mt-4">
						<button class="btn btn-primary w-full">Login</button>
					</div>
				</form>
			</fieldset>
		</div>

		<input type="radio" name="my_tabs_2" class="tab" aria-label="Register" />
		<div class="tab-content bg-base-100">
			<fieldset class="fieldset p-4">
				<form method="POST" action="{{ route('register') }}">
					@csrf

					<livewire:input label="Name" type="text" placeholder="Full name" name="name" :value="old('name')" required />

					<livewire:input label="Username" type="text" placeholder="Username" name="username" :value="old('username')" required class="mb-2"/>

					<livewire:input label="Email" type="email" placeholder="email@example.com" name="email" :value="old('email')" required class="mb-2"/>

					<livewire:input label="Password" type="password" placeholder="••••••••" name="password" required class="mb-2"/>

					<livewire:input label="Confirm Password" type="password" placeholder="••••••••" name="password_confirmation" required class="mb-2"/>

					<div class="flex w-full mt-4">
						<button class="btn btn-primary w-full">Register</button>
					</div>
				</form>
			</fieldset>
		</div>
	</div>
</div>