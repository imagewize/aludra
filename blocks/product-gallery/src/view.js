/**
 * Prev / Next and thumbnail controls for `aludra/product-gallery`.
 *
 * The slides sit in a scroll-snap track, so swiping and keyboard scrolling
 * work without this file; it only wires the buttons and keeps the counter and
 * active thumbnail in step with the visible slide.
 *
 * No build step: plain browser JavaScript, no dependencies.
 */
( function () {
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document
		.querySelectorAll( '.aludra-product-gallery--slider' )
		.forEach( ( gallery ) => {
			const track = gallery.querySelector(
				'.aludra-product-gallery__track'
			);
			const slides = gallery.querySelectorAll(
				'.aludra-product-gallery__slide'
			);
			const current = gallery.querySelector(
				'.aludra-product-gallery__current'
			);
			const thumbs = gallery.querySelectorAll(
				'.aludra-product-gallery__thumbs button'
			);

			if ( ! track || slides.length < 2 ) {
				return;
			}

			const index = () =>
				Math.round( track.scrollLeft / track.clientWidth );

			const goTo = ( i ) => {
				const next = Math.max( 0, Math.min( slides.length - 1, i ) );
				track.scrollTo( {
					left: next * track.clientWidth,
					behavior: reduce.matches ? 'auto' : 'smooth',
				} );
			};

			const sync = () => {
				const i = index();
				if ( current ) {
					current.textContent = i + 1;
				}
				thumbs.forEach( ( thumb, n ) =>
					thumb.setAttribute( 'aria-current', n === i ? 'true' : 'false' )
				);
			};

			gallery
				.querySelectorAll( '[data-direction]' )
				.forEach( ( button ) =>
					button.addEventListener( 'click', () =>
						goTo( index() + Number( button.dataset.direction ) )
					)
				);

			thumbs.forEach( ( thumb ) =>
				thumb.addEventListener( 'click', () =>
					goTo( Number( thumb.dataset.index ) )
				)
			);

			track.addEventListener( 'scroll', sync, { passive: true } );
			sync();
		} );
} )();
