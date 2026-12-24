/**
 * Cart suggestions: fills the empty element in the mini cart. See
 * includes/cart-suggestions.php.
 *
 * No build step: plain browser JavaScript, no dependencies.
 */
( function () {
	const store = window.aludraStore;
	const config = window.aludraStoreConfig?.[ 'cart-suggestions' ];

	if ( ! store || ! config ) {
		return;
	}

	let stale = true;
	let latest = 0;
	let timer;

	// Looked up each time: the mini cart may render its drawer again.
	const containers = () =>
		document.querySelectorAll( '.aludra-cart-suggestions' );

	async function refresh() {
		const request = ++latest;
		stale = false;

		try {
			const response = await fetch( config.endpoint, {
				credentials: 'same-origin',
				cache: 'no-store',
			} );
			const result = await response.json();

			if ( request !== latest || ! result.success ) {
				return;
			}

			containers().forEach( ( container ) => {
				const hadFocus = container.contains(
					container.ownerDocument.activeElement
				);
				container.innerHTML = result.data.html;
				if ( hadFocus ) {
					// Stay in the cart, also when nothing is left to suggest.
					(
						container.querySelector( 'h3' ) ||
						container.closest( '.wc-block-mini-cart__items' )
					)?.focus();
				}
			} );
		} catch ( error ) {
			stale = true; // Leave what is there and try again next time.
		}
	}

	/** Changes come in bursts, such as a quantity stepper. */
	function changed() {
		stale = true;
		clearTimeout( timer );
		timer = setTimeout( refresh, 300 );
	}

	async function add( button ) {
		if ( button.getAttribute( 'aria-disabled' ) === 'true' ) {
			return;
		}

		const item = button.closest( 'li' );
		item.querySelector( '[role="alert"]' )?.remove();
		button.setAttribute( 'aria-disabled', 'true' );

		try {
			await store.addToCart( {
				id: Number( button.dataset.productId ),
				quantity: 1,
			} );
			store.cartChanged();
		} catch ( error ) {
			const message = document.createElement( 'p' );
			message.className = 'aludra-cart-suggestions__error';
			message.setAttribute( 'role', 'alert' );
			message.textContent = error.message;
			item.append( message );
			button.removeAttribute( 'aria-disabled' );
		}
	}

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest?.(
			'button.aludra-cart-suggestions__add'
		);
		if ( button ) {
			add( button );
		}
	} );

	// A quick view opened from a suggestion returns focus to it, but adding to
	// the cart has replaced it by then. `close` does not bubble, hence capturing.
	document.addEventListener(
		'close',
		( event ) => {
			const active = document.activeElement;
			if (
				event.target.matches( '.aludra-quick-view' ) &&
				// Still in the panel while that fades out.
				( active === document.body || event.target.contains( active ) )
			) {
				document
					.querySelector(
						'.wc-block-components-drawer__screen-overlay:not(.wc-block-components-drawer__screen-overlay--is-hidden) .aludra-cart-suggestions__heading'
					)
					?.focus();
			}
		},
		true
	);

	[ 'pointerover', 'focusin', 'click' ].forEach( ( name ) =>
		document.addEventListener( name, ( event ) => {
			if (
				stale &&
				event.target.closest?.( '.wc-block-mini-cart__button' )
			) {
				refresh();
			}
		} )
	);

	document.addEventListener( 'wc-blocks_added_to_cart', changed );
	document.addEventListener( 'wc-blocks_removed_from_cart', changed );
	window.addEventListener( 'wc-blocks_store_sync_required', changed );
} )();
