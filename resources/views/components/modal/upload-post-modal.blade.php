<dialog id="create_post_modal" class="modal">
	<div class="modal-box">
		<fieldset id="file_upload_box" class="fieldset">
			<input type="file" class="file-input w-full" />
			<label class="label">Max size 2MB</label>
		</fieldset>
		<div class="modal-body-wrapper flex flex-col">
			<div id="upload_wrapper" class="w-full"></div>
			<textarea id="imageDescription" class="textarea" placeholder="Image description" name="description"></textarea>
			<div class="self-end">
				<button id="upload_button" class="invisible btn btn-primary">Upload</button>
			</div>
		</div>
	</div>
	<form method="dialog" class="modal-backdrop">
		<button>close</button>
	</form>
	<script>
		// upload image.
		// Display uploaded image.
		// Create comment box for image.
		// Add button for post publish.
		// Handle post publish.

		let fileInput = document.querySelector( '#create_post_modal input[type="file"]' );
		fileInput.addEventListener( 'change', ( event ) => {
			let file = event.target.files[ 0 ];
			if ( file ) {
				let reader = new FileReader();
				reader.onload = ( e ) => {
					let img = document.createElement( 'img' );
					img.src = e.target.result;
					document.querySelector( '#upload_wrapper' ).appendChild( img );
					document.querySelector( '#file_upload_box' ).style.display = 'none';
					document.querySelector( '#upload_button' ).style.visibility = 'visible';
				};
				reader.readAsDataURL( file );
			}
		} );

		let imageDescription = document.getElementById('imageDescription');
		imageDescription.addEventListener('input', (event) => {
			const description = event.target.value;
			return description
		});

		const uploadImage = () => {
			fetch( '{{ route('posts.create') }}', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-CSRF-TOKEN': '{{ csrf_token() }}'
				},
				body: JSON.stringify( {
					description: imageDescription,
					image: fileInput.files[0]
				} )
			} ).then( response => {
				if ( response.ok ) {
					console.log( 'Image uploaded successfully' );
				} else {
					console.error( 'Image upload failed' );
				}
			} ).catch( error => {
				console.error( 'Error:', error );
			} );
		}

	</script>
</dialog>