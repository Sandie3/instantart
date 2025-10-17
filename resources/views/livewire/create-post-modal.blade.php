<dialog id="create_post_modal" class="modal">
	<div class="modal-box">
		<fieldset id="file_upload_box" class="fieldset">
			<input type="file" class="file-input w-full" />
			<label class="label">Max size 2MB</label>
		</fieldset>
		<div class="modal-body-wrapper flex flex-col invisible">
			<div id="upload_wrapper" class="w-full"></div>
			<textarea id="imageDescription" class="textarea w-full resize-none" placeholder="Image description" name="description"></textarea>
			<div class="self-end">
				<button id="upload_button" class="btn btn-primary" onclick="uploadImage()">Upload</button>
			</div>
		</div>
	</div>
	<form method="dialog" class="modal-backdrop">
		<button>close</button>
	</form>
	<script>
		let file, description;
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
					document.querySelector( '.modal-body-wrapper' ).style.visibility = 'visible';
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


		const uploadImage = () => {
			console.log(file);
			console.log(fileToBase64(file));
			fetch( '{{ route('posts.create') }}', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-CSRF-TOKEN': '{{ csrf_token() }}'
				},
				body: JSON.stringify( {
					description: imageDescription.value,
					b64image: file ? fileToBase64(file) : null,
					visibility: 'public'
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

		const fileToBase64 = (file) => {
			return new Promise((resolve, reject) => {
				const reader = new FileReader();
				reader.readAsDataURL(file);
				reader.onload = () => resolve(reader.result);
				reader.onerror = error => reject(error);
				return reader.value;
			});
		};

	</script>
</dialog>