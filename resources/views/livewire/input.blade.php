<div class="w-full">
	@if($floating)
		<label class="floating-label">
			<span>{{ $label ?? '' }}</span>
			<input type="{{ $type }}" placeholder="{{ $placeholder ?? 'Type here...' }}" class="input input-md w-full {{ $class ?? '' }}" name="{{ $name }}" {{ $required ? 'required' : '' }}/>
		</label>
	@else
		<legend class="fieldset-legend text-sm justify-start">
			<span>{{ $label ?? '' }}</span>
			<span class="text-error">{{ $required ? "*" : '' }}</span>
		</legend>
		<input type="{{ $type }}" class="input w-full {{ $class ?? '' }}" placeholder="{{ $placeholder ?? 'Type here...' }}" name="{{ $name }}" {{ $required ? 'required' : '' }}/>
	@endif

	@error('value')
		<div class="label">
			<span class="label-text-alt text-error">{{ $message }}</span>
		</div>
	@enderror
</div>


