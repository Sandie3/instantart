<dialog id="create_post_modal" class="modal">
	<div class="modal-box">
		<fieldset id="file_upload_box" class="fieldset">
			<input type="file" class="file-input w-full" />
			<label class="label">Max size 2MB</label>
		</fieldset>
		<div class="modal-body-wrapper hidden">
			<div class="flex flex-col">
				<div id="upload_wrapper" class="w-full"></div>
				<textarea id="imageDescription" class="textarea w-full resize-none" placeholder="Image description" name="description"></textarea>
				<div class="self-end">
					<button id="upload_button" class="btn btn-primary" onclick="uploadImage()">Upload</button>
				</div>
			</div>
		</div>
	</div>
	<form method="dialog" class="modal-backdrop">
		<button>close</button>
	</form>
	<script>
		let file, description;
		let modal = document.querySelector( '#create_post_modal' );
		let fileInput = document.querySelector( '#create_post_modal input[type="file"]' );
		fileInput.addEventListener( 'change', ( event ) => {
			file = event.target.files[ 0 ];
			if ( file ) {
				let reader = new FileReader();
				reader.onload = ( e ) => {
					let img = document.createElement( 'img' );
					img.src = e.target.result;
					document.querySelector( '#upload_wrapper' ).appendChild( img );
					document.querySelector( '#file_upload_box' ).style.display = 'none';
					document.querySelector( '.modal-body-wrapper' ).style.display = 'block';
				};
				reader.readAsDataURL( file );
			}
			console.log(file);
		} );

		let imageDescription = document.getElementById('imageDescription');
		imageDescription.addEventListener('input', (event) => {
			description = event.target.value;
			console.log(description);
		});

		const uploadImage = async () => {
			console.log('file', [file]);
			let body = new FormData();
			body.append('description', imageDescription.value);
			let b64image = file ? await fileToBase64(file) : null;
			console.log('fileToBase64', [b64image]);
			body.append('b64image', b64image);
			body.append('visibility', 'public');
			console.log('Form body', [...body]);
			fetch( '{{ route('posts.create') }}', {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': '{{ csrf_token() }}'
				},
				body: body
			} ).then( response => {
				if ( response.ok ) {
					console.log( 'Image uploaded successfully' );
					document.querySelector( '#upload_wrapper' ).innerHTML = '';
					document.querySelector( '#file_upload_box' ).style.display = 'block';
					document.querySelector( '.modal-body-wrapper' ).style.display = 'none';
					fileInput.value = '';
					imageDescription.value = '';
					modal.close();
					Livewire.dispatch('postUploaded', [@json(Auth::user())]);
				} else {
					console.error( 'Image upload failed' );
				}
			} ).catch( error => {
				console.error( 'Error:', error );
			} );
		};

		const fileToBase64 = (file) => {
			return new Promise((resolve, reject) => {
				const reader = new FileReader();
				reader.readAsDataURL(file);
				reader.onload = () => resolve(reader.result);
				reader.onerror = error => reject(error);
			});
		};
	</script>
</dialog>