/**
 * Live search: a panel with products that match while the visitor types. See
 * includes/live-search.php.
 *
 * No build step: plain browser JavaScript, no dependencies.
 */
( function () {
	const store = window.aludraStore;
	const config = window.aludraStoreConfig?.[ 'live-search' ];

	if ( ! store || ! config ) {
		return;
	}

	const results = new Map();
	let dialog;
	let timer;
	let request;

	const part = ( name ) =>
		dialog.querySelector( '.aludra-live-search__' + name );

	function createDialog() {
		dialog = store.createDialog( 'aludra-live-search' );
		dialog.setAttribute( 'aria-label', config.i18n.label );
		dialog.querySelector( '.aludra-dialog__content' ).innerHTML =
			config.html;
		part( 'input' ).addEventListener( 'input', () => {
			clearTimeout( timer );
			timer = setTimeout( search, 200 );
		} );
		part( 'form' ).addEventListener( 'reset', () => {
			clearTimeout( timer );
			// The field is only empty after this event.
			setTimeout( () => {
				search();
				part( 'input' ).focus();
			} );
		} );
	}

	/**
	 * Show results, or the categories when there are none to show.
	 *
	 * @param {string} html   Results.
	 * @param {string} status Line above them.
	 */
	function show( html, status ) {
		part( 'results' ).innerHTML = html;
		part( 'status' ).textContent = status;
		part( 'idle' )?.toggleAttribute( 'hidden', html !== '' );
		dialog.classList.toggle( 'has-results', html !== '' );
		dialog.removeAttribute( 'aria-busy' );
	}

	async function search() {
		const term = part( 'input' ).value.trim();

		request?.abort();

		if ( term.length < 2 ) {
			show( '', '' );
			return;
		}

		if ( ! results.has( term ) ) {
			const current = new AbortController();
			const url = new URL( config.endpoint, window.location.href );
			url.searchParams.set( 'term', term );
			request = current;

			// Earlier results stay until the new ones are in, so nothing flickers.
			dialog.setAttribute( 'aria-busy', 'true' );
			if ( ! part( 'results' ).innerHTML ) {
				part( 'status' ).textContent = config.i18n.loading;
			}

			try {
				const response = await fetch( url, {
					credentials: 'same-origin',
					signal: current.signal,
				} );
				const result = await response.json();
				if ( ! result.success ) {
					throw new Error( 'No results' );
				}
				results.set( term, result.data );
			} catch ( error ) {
				if ( ! current.signal.aborted ) {
					show( '', config.i18n.error );
				}
				return;
			}

			if ( current.signal.aborted ) {
				return;
			}
		}

		const { html, status } = results.get( term );
		show( html, status );
	}

	// Capturing, to come before the Search block's own handler, which would
	// unfold its input in the header.
	document.addEventListener(
		'click',
		( event ) => {
			if ( ! event.target.closest?.( '[data-aludra-live-search]' ) ) {
				return;
			}

			event.preventDefault();
			event.stopImmediatePropagation();

			if ( ! dialog ) {
				createDialog();
			}

			store.showDialog( dialog );
			part( 'input' ).focus();
			part( 'input' ).select();
		},
		true
	);
} )();
