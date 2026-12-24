/**
 * What the store features share: dialogs and adding to the cart. See
 * includes/store-features.php.
 *
 * No build step: plain browser JavaScript, no dependencies.
 */
( function () {
	const { cart, i18n } = window.aludraStoreConfig;

	// Without <dialog> the features stay off and every link just works.
	if ( ! ( 'HTMLDialogElement' in window ) ) {
		return;
	}

	/**
	 * Create a dialog with a close button and an element for its content.
	 *
	 * @param {string} className Class of the feature.
	 * @return {HTMLDialogElement} The dialog, closed.
	 */
	function createDialog( className ) {
		const dialog = document.createElement( 'dialog' );
		dialog.className = 'aludra-dialog ' + className;

		const content = document.createElement( 'div' );
		content.className = 'aludra-dialog__content';

		const close = document.createElement( 'button' );
		close.type = 'button';
		close.className = 'aludra-dialog__close';
		close.setAttribute( 'aria-label', i18n.close );
		close.innerHTML =
			'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';
		close.addEventListener( 'click', () => dialog.close() );

		dialog.append( content, close );

		// The backdrop belongs to the dialog element, so compare positions.
		dialog.addEventListener( 'mousedown', ( event ) => {
			const box = dialog.getBoundingClientRect();
			if (
				event.target === dialog &&
				( event.clientX < box.left ||
					event.clientX > box.right ||
					event.clientY < box.top ||
					event.clientY > box.bottom )
			) {
				dialog.close();
			}
		} );

		document.body.append( dialog );
		return dialog;
	}

	/**
	 * Open a dialog; the page behind it neither scrolls nor shifts.
	 *
	 * @param {HTMLDialogElement} dialog Dialog.
	 */
	function showDialog( dialog ) {
		if ( dialog.open ) {
			return;
		}

		const root = document.documentElement;
		root.style.setProperty(
			'--aludra-dialog-scrollbar',
			window.innerWidth - root.clientWidth + 'px'
		);
		dialog.showModal();
	}

	/**
	 * Add through the Store API. Its nonce comes from a cart request made now,
	 * because one printed in the page would expire in a page cache.
	 *
	 * @param {Object} item Item to add.
	 * @throws {Error} With a message to show.
	 */
	async function addToCart( item ) {
		let message = '';

		try {
			const current = await fetch( cart, {
				credentials: 'same-origin',
				cache: 'no-store',
			} );
			const response = await fetch( cart + '/add-item', {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'Content-Type': 'application/json',
					Nonce: current.headers.get( 'Nonce' ) || '',
				},
				body: JSON.stringify( item ),
			} );

			if ( response.ok ) {
				return;
			}

			// Messages hold HTML entities.
			message = new window.DOMParser().parseFromString(
				( await response.json() ).message || '',
				'text/html'
			).body.textContent;
		} catch ( error ) {
			// Offline, or not JSON: the general message will do.
		}

		throw new Error( message || i18n.error );
	}

	/** Tell the mini cart, the free shipping bar and the suggestions. */
	function cartChanged() {
		document.body.dispatchEvent(
			new CustomEvent( 'wc-blocks_added_to_cart', {
				bubbles: true,
				cancelable: true,
				detail: { preserveCartData: false },
			} )
		);
	}

	window.aludraStore = {
		i18n,
		createDialog,
		showDialog,
		addToCart,
		cartChanged,
	};
} )();
