/**
 * Quick view: opens from the "Select options" button on a product card, lets
 * the visitor choose a variation and adds it to the cart. See
 * includes/quick-view.php.
 *
 * No build step: plain browser JavaScript, no dependencies.
 */
( function () {
	const store = window.aludraStore;
	const config = window.aludraStoreConfig?.[ 'quick-view' ];

	if ( ! store || ! config ) {
		return;
	}

	const SELECTOR = 'a[data-aludra-quick-view]';
	const requests = new Map();
	let dialog;
	let product;
	let latest = 0;
	let closing;

	/**
	 * Fetch a product once; a failed request is not kept.
	 *
	 * @param {string} id Product ID.
	 * @return {Promise<Object>} Form markup and variations.
	 */
	function load( id ) {
		if ( ! requests.has( id ) ) {
			const url = new URL( config.endpoint, window.location.href );
			url.searchParams.set( 'product_id', id );

			const request = fetch( url, { credentials: 'same-origin' } )
				.then( ( response ) => response.json() )
				.then( ( result ) => {
					if ( ! result.success ) {
						throw new Error( 'No quick view' );
					}
					return result.data;
				} );

			request.catch( () => requests.delete( id ) );
			requests.set( id, request );
		}

		return requests.get( id );
	}

	function createDialog() {
		dialog = store.createDialog( 'aludra-quick-view' );
		dialog.setAttribute( 'aria-labelledby', 'aludra-quick-view-title' );
		dialog.addEventListener( 'close', () => clearTimeout( closing ) );
		dialog.addEventListener( 'change', update );
		dialog.addEventListener( 'submit', submit );
	}

	function form() {
		return dialog.querySelector( 'form' );
	}

	/**
	 * The chosen options, keyed by field name.
	 *
	 * @return {Object<string, string>} Choices.
	 */
	function chosen() {
		return Object.fromEntries( new FormData( form() ) );
	}

	/**
	 * Find the variation for a set of choices, one that can be bought first.
	 *
	 * @param {Object<string, string>} choices Choices, not necessarily all.
	 * @return {Object|undefined} Variation.
	 */
	function find( choices ) {
		const matches = product.variations.filter( ( { attributes } ) =>
			Object.entries( choices ).every(
				( [ name, value ] ) =>
					! attributes[ name ] || attributes[ name ] === value
			)
		);

		return matches.find( ( { available } ) => available ) || matches[ 0 ];
	}

	/**
	 * Start with the color picked on the card, then the product's defaults,
	 * then the first variation that can be bought.
	 *
	 * @param {Element|null} card Product card.
	 */
	function preselect( card ) {
		const names = new Set();
		form()
			.querySelectorAll( 'input[type="radio"]' )
			.forEach( ( input ) => names.add( input.name ) );

		const choices = {};
		names.forEach( ( name ) => {
			if ( product.defaults[ name ] ) {
				choices[ name ] = product.defaults[ name ];
			}
		} );

		// A theme's own swatches take part by carrying these two attributes.
		card?.querySelectorAll( 'input[data-attribute]:checked' ).forEach(
			( input ) => {
				if ( names.has( input.dataset.attribute ) ) {
					choices[ input.dataset.attribute ] = input.value;
				}
			}
		);

		const variation = find( choices ) || product.variations[ 0 ];

		names.forEach( ( name ) => {
			const inputs = [ ...form().elements ].filter(
				( input ) => input.name === name
			);
			const value =
				variation.attributes[ name ] || choices[ name ] || '';
			const input =
				inputs.find( ( item ) => item.value === value ) || inputs[ 0 ];

			input.checked = true;
		} );
	}

	/** Bring the price, photo, labels and button in line with the choices. */
	function update() {
		const choices = chosen();
		const variation = find( choices );
		const button = form().querySelector( '[type="submit"]' );

		form()
			.querySelectorAll( 'fieldset' )
			.forEach( ( fieldset ) => {
				fieldset.querySelectorAll( 'input' ).forEach( ( input ) => {
					// Still selectable when sold out, so no choice is a dead end.
					const match = find( {
						...choices,
						[ input.name ]: input.value,
					} );
					input.parentElement.classList.toggle(
						'is-unavailable',
						! match?.available
					);

					if ( input.checked ) {
						fieldset.querySelector(
							'.aludra-quick-view__current'
						).textContent = input.dataset.label;
					}
				} );
			} );

		if ( variation ) {
			dialog.querySelector( '.aludra-quick-view__price' ).innerHTML =
				variation.price;

			const image = dialog.querySelector( '.aludra-quick-view__image' );
			if ( product.image !== variation.image ) {
				product.image = variation.image;
				image.innerHTML = variation.image;
			}
		}

		button.disabled = ! variation?.available;
		button.textContent = config.i18n.add;
		if ( ! variation ) {
			button.textContent = config.i18n.unavailable;
		} else if ( ! variation.available ) {
			button.textContent = config.i18n.soldOut;
		}

		message( '' );
	}

	function message( text, isError = false ) {
		const element = dialog.querySelector( '.aludra-quick-view__message' );
		element.textContent = text;
		element.classList.toggle( 'is-error', isError );
	}

	async function submit( event ) {
		event.preventDefault();

		const choices = chosen();
		const variation = find( choices );
		const current = form();
		const button = current.querySelector( '[type="submit"]' );

		// Not `disabled` while adding: that would drop the keyboard focus.
		if (
			! variation?.available ||
			button.getAttribute( 'aria-disabled' ) === 'true'
		) {
			return;
		}

		button.setAttribute( 'aria-disabled', 'true' );
		button.textContent = config.i18n.adding;
		message( '' );

		try {
			await store.addToCart( {
				id: variation.id,
				quantity: 1,
				variation: Object.entries( choices ).map(
					( [ attribute, value ] ) => ( { attribute, value } )
				),
			} );
		} catch ( error ) {
			if ( current.isConnected ) {
				button.removeAttribute( 'aria-disabled' );
				button.textContent = config.i18n.add;
				message( error.message, true );
			}
			return;
		}

		requests.clear(); // Stock may have changed.

		if ( config.redirect ) {
			window.location.assign( config.redirect );
			return;
		}

		const opensDrawer = document.querySelector(
			'[data-wp-on-document--wc-blocks_added_to_cart---open-drawer]'
		);

		if ( current.isConnected ) {
			if ( opensDrawer ) {
				dialog.close();
			} else {
				button.textContent = store.i18n.added;
				message( store.i18n.added );
				closing = setTimeout( () => dialog.close(), 1400 );
			}
		}

		store.cartChanged();
	}

	async function open( link ) {
		const request = ++latest;
		let data;

		link.setAttribute( 'aria-busy', 'true' );

		try {
			data = await load( link.dataset.aludraQuickView );
		} catch ( error ) {
			if ( request === latest ) {
				window.location.assign( link.href );
			}
			return;
		} finally {
			link.removeAttribute( 'aria-busy' );
		}

		// Another card was clicked in the meantime.
		if ( request !== latest ) {
			return;
		}

		if ( ! dialog ) {
			createDialog();
		}

		product = { ...data, image: '' };
		dialog.querySelector( '.aludra-dialog__content' ).innerHTML =
			data.html;
		preselect( link.closest( '.wc-block-product, li.product' ) );
		update();

		store.showDialog( dialog );
		form().querySelector( 'input:checked' )?.focus();
	}

	document.addEventListener( 'click', ( event ) => {
		const link = event.target.closest?.( SELECTOR );

		if (
			! link ||
			event.button !== 0 ||
			event.metaKey ||
			event.ctrlKey ||
			event.shiftKey ||
			event.altKey
		) {
			return;
		}

		event.preventDefault();
		open( link );
	} );

	// Fetch ahead when the visitor reaches for the button.
	[ 'pointerover', 'focusin' ].forEach( ( name ) =>
		document.addEventListener( name, ( event ) => {
			const link = event.target.closest?.( SELECTOR );
			if ( link ) {
				load( link.dataset.aludraQuickView ).catch( () => {} );
			}
		} )
	);
} )();
