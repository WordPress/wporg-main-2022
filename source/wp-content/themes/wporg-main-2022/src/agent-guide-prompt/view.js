/**
 * "Create a prompt for your agent" panel on wordpress.org/agents/.
 *
 * Two modes:
 * - link: a short prompt that points the agent at the guide's URLs.
 * - full: the same instructions plus the whole guide (llms-full.txt), for
 *         agents that can't open links. The guide is downloaded on first copy.
 *
 * All text comes from the block's `data-strings` attribute (see index.php).
 *
 * Security: don't prefill the goal (or anything else) from the URL, e.g.
 * `/agents/?goal=…`. That would let anyone share a wordpress.org link whose
 * "official" prompt carries their own instructions to the visitor's agent.
 */

// Give up on downloading the full guide after this many milliseconds.
const FETCH_TIMEOUT = 15000;

// The guide is about 230 KB. Refuse anything far bigger than expected.
const MAX_GUIDE_LENGTH = 2000000;

const init = ( panel ) => {
	let strings;
	try {
		strings = JSON.parse( panel.dataset.strings );
	} catch {
		return;
	}

	const goalInput = panel.querySelector( '.wporg-agent-guide-prompt__goal' );
	const preview = panel.querySelector( '.wporg-agent-guide-prompt__preview' );
	const copyButton = panel.querySelector( '.wporg-agent-guide-prompt__copy' );
	const status = panel.querySelector( '.wporg-agent-guide-prompt__status' );
	const modeInputs = panel.querySelectorAll( 'input[type="radio"]' );

	let fullGuideText = null; // Loaded once, the first time it's needed.

	const currentMode = () => {
		const checked = panel.querySelector( 'input[type="radio"]:checked' );
		return checked ? checked.value : 'link';
	};

	const goalLine = () => {
		const goal = goalInput.value.trim() || strings.goalPlaceholder;
		return strings.goalLabel + ' ' + goal;
	};

	const linkPrompt = () => strings.link + '\n\n' + goalLine();

	const fullPromptHeader = () => [ strings.fullIntro, '', goalLine(), '', strings.fullBegin ].join( '\n' );

	const setStatus = ( message, kind ) => {
		status.textContent = message;
		status.classList.toggle( 'is-ok', 'ok' === kind );
		status.classList.toggle( 'is-error', 'error' === kind );
	};

	const render = () => {
		if ( 'full' === currentMode() ) {
			preview.textContent = [ fullPromptHeader(), '', strings.fullPlaceholder, '', strings.fullEnd ].join(
				'\n'
			);
		} else {
			preview.textContent = linkPrompt();
		}
		setStatus( '', '' );
	};

	const fetchGuide = async () => {
		const response = await window.fetch( strings.fullTextUrl, {
			credentials: 'omit',
			referrerPolicy: 'no-referrer',
			signal: window.AbortSignal.timeout( FETCH_TIMEOUT ),
		} );
		if ( ! response.ok ) {
			throw new Error( 'HTTP ' + response.status );
		}
		// Only ever copy plain text, and never something unexpectedly huge.
		const type = response.headers.get( 'content-type' ) || '';
		if ( ! type.startsWith( 'text/plain' ) ) {
			throw new Error( 'Unexpected content type' );
		}
		const text = await response.text();
		if ( text.length > MAX_GUIDE_LENGTH ) {
			throw new Error( 'Guide too large' );
		}
		return text;
	};

	const loadFullGuide = async () => {
		if ( ! fullGuideText ) {
			fullGuideText = await fetchGuide();
		}
		return fullGuideText;
	};

	const buildPrompt = async () => {
		if ( 'full' === currentMode() ) {
			const guide = await loadFullGuide();
			return fullPromptHeader() + '\n\n' + guide.trim() + '\n\n' + strings.fullEnd + '\n';
		}
		return linkPrompt();
	};

	// Fallback for browsers without the async Clipboard API.
	const legacyCopy = ( text ) => {
		const area = document.createElement( 'textarea' );
		area.value = text;
		area.setAttribute( 'readonly', '' );
		area.style.position = 'fixed';
		area.style.opacity = '0';
		document.body.appendChild( area );
		area.select();
		let copied = false;
		try {
			copied = document.execCommand( 'copy' );
		} catch {
			copied = false;
		}
		document.body.removeChild( area );
		return copied;
	};

	/*
	 * Write to the clipboard. Safari only allows this during the click, so
	 * when the text is still downloading, hand it a promise via ClipboardItem.
	 */
	const writeClipboard = async ( textPromise ) => {
		const clipboard = window.navigator.clipboard;
		if ( clipboard && window.isSecureContext ) {
			if ( window.ClipboardItem && clipboard.write ) {
				try {
					const blob = textPromise.then(
						( text ) => new window.Blob( [ text ], { type: 'text/plain' } )
					);
					await clipboard.write( [ new window.ClipboardItem( { 'text/plain': blob } ) ] );
					return true;
				} catch {
					// Fall through to writeText.
				}
			}
			try {
				await clipboard.writeText( await textPromise );
				return true;
			} catch {
				// Fall through to the legacy method.
			}
		}
		return legacyCopy( await textPromise );
	};

	const copy = async () => {
		if ( copyButton.hasAttribute( 'aria-disabled' ) ) {
			return;
		}
		// The `disabled` attribute would drop keyboard focus from the button.
		copyButton.setAttribute( 'aria-disabled', 'true' );
		const mode = currentMode();
		setStatus( 'full' === mode ? strings.loading : '', '' );
		const textPromise = buildPrompt();
		try {
			const copied = await writeClipboard( textPromise );
			if ( ! copied ) {
				throw new Error( 'copy refused' );
			}
			const text = await textPromise;
			const size = String( Math.round( text.length / 1000 ) );
			setStatus( 'full' === mode ? strings.copiedFull.replace( '%s', size ) : strings.copied, 'ok' );
		} catch {
			if ( 'full' === mode ) {
				setStatus( strings.errorFull + ' ', 'error' );
				const link = document.createElement( 'a' );
				link.href = strings.fullTextUrl;
				link.textContent = strings.errorFullLink;
				status.appendChild( link );
			} else {
				setStatus( strings.error, 'error' );
			}
		} finally {
			copyButton.removeAttribute( 'aria-disabled' );
		}
	};

	goalInput.addEventListener( 'input', render );
	modeInputs.forEach( ( input ) => input.addEventListener( 'change', render ) );
	copyButton.addEventListener( 'click', copy );
	render();
};

document.querySelectorAll( '.wp-block-wporg-agent-guide-prompt' ).forEach( init );
