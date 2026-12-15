( function () {
	const code = document.querySelector( '.start-command code' );
	if ( ! code || ! navigator.clipboard ) {
		return;
	}

	const { __ } = wp.i18n;
	const button = document.createElement( 'button' );
	button.type = 'button';
	button.className = 'dashicons dashicons-admin-page';
	button.setAttribute( 'aria-label', __( 'Copy command', 'wporg' ) );
	let timer;

	button.addEventListener( 'click', async () => {
		try {
			await navigator.clipboard.writeText( code.textContent );
			wp.a11y.speak( __( 'Command copied.', 'wporg' ) );
			button.classList.replace( 'dashicons-admin-page', 'dashicons-yes' );
			clearTimeout( timer );
			timer = setTimeout( () => {
				button.classList.replace( 'dashicons-yes', 'dashicons-admin-page' );
			}, 2000 );
		} catch {
			code.ownerDocument.defaultView.getSelection().selectAllChildren( code );
			wp.a11y.speak( __( 'Command selected. Copy it manually.', 'wporg' ) );
		}
	} );

	code.closest( '.start-command' ).append( button );
} )();
