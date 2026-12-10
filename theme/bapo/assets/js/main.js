/**
 * БАПО — малко JavaScript: мобилно меню, подменюта, сянка на хедъра, леко появяване.
 * Сайтът работи напълно и без JS.
 */
( function () {
	'use strict';

	var doc = document.documentElement;
	doc.classList.add( 'bapo-js' );

	var header = document.querySelector( '[data-bapo-header]' );
	var nav = document.querySelector( '[data-bapo-nav]' );
	var toggle = document.querySelector( '[data-bapo-menu-toggle]' );
	var desktop = window.matchMedia( '(min-width: 1100px)' );

	/* ---------- Мобилно меню ---------- */
	function setMenu( open ) {
		if ( ! nav || ! toggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		document.body.classList.toggle( 'bapo-nav-open', open );
		if ( open ) {
			var first = nav.querySelector( 'a, button' );
			if ( first ) {
				first.focus();
			}
		}
	}

	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		var openSub = nav && nav.querySelector( '.bapo-nav__sub.is-open' );
		if ( openSub ) {
			closeSub( openSub );
			return;
		}
		if ( nav && nav.classList.contains( 'is-open' ) ) {
			setMenu( false );
			toggle.focus();
		}
	} );

	desktop.addEventListener( 'change', function ( e ) {
		if ( e.matches ) {
			setMenu( false );
		}
	} );

	/* ---------- Подменюта ---------- */
	function closeSub( sub ) {
		sub.classList.remove( 'is-open' );
		var btn = nav.querySelector( '[aria-controls="' + sub.id + '"]' );
		if ( btn ) {
			btn.setAttribute( 'aria-expanded', 'false' );
		}
	}

	if ( nav ) {
		nav.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '[aria-controls^="bapo-sub-"]' );
			if ( ! btn ) {
				return;
			}
			var sub = document.getElementById( btn.getAttribute( 'aria-controls' ) );
			if ( ! sub ) {
				return;
			}
			var open = btn.getAttribute( 'aria-expanded' ) !== 'true';
			// На десктоп отваряме само едно подменю.
			if ( desktop.matches && open ) {
				nav.querySelectorAll( '.bapo-nav__sub.is-open' ).forEach( closeSub );
			}
			sub.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( desktop.matches && ! nav.contains( e.target ) ) {
				nav.querySelectorAll( '.bapo-nav__sub.is-open' ).forEach( closeSub );
			}
		} );
	}

	/* ---------- Сянка на хедъра при скрол ---------- */
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* ---------- Леко появяване (уважава prefers-reduced-motion) ---------- */
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( ! reduce && 'IntersectionObserver' in window ) {
		var targets = document.querySelectorAll(
			'.bapo-content > .wp-block-group > *, .bapo-content .bapo-cards > *, .bapo-content .bapo-steps > *, .bapo-grid > *, .bapo-trainings > *'
		);
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.05 }
		);
		targets.forEach( function ( el ) {
			// Не крием нищо, което вече е във видимата част.
			if ( el.getBoundingClientRect().top < window.innerHeight * 0.92 ) {
				return;
			}
			el.classList.add( 'bapo-reveal' );
			io.observe( el );
		} );
	}
}() );
