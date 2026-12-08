/**
 * Accessible navigation toggle and keyboard submenu handling for Hello MoonBuilder.
 */
( function () {
	var siteNavigation = document.getElementById( 'site-navigation' );
	if ( ! siteNavigation ) {
		return;
	}

	var button = siteNavigation.querySelector( '.menu-toggle' );
	var menu   = siteNavigation.querySelector( 'ul.menu' );

	if ( ! button || ! menu ) {
		return;
	}

	button.addEventListener( 'click', function () {
		var expanded = button.getAttribute( 'aria-expanded' ) === 'true';
		button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
		siteNavigation.classList.toggle( 'toggled', ! expanded );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' ) {
			if ( siteNavigation.classList.contains( 'toggled' ) ) {
				siteNavigation.classList.remove( 'toggled' );
				button.setAttribute( 'aria-expanded', 'false' );
				button.focus();
			}
			var focused = siteNavigation.querySelectorAll( 'li.focus' );
			for ( var i = 0; i < focused.length; i++ ) {
				focused[ i ].classList.remove( 'focus' );
			}
		}
	} );

	var links = menu.getElementsByTagName( 'a' );
	for ( var i = 0; i < links.length; i++ ) {
		links[ i ].addEventListener( 'focus', toggleFocus, true );
		links[ i ].addEventListener( 'blur', toggleFocus, true );
	}

	function toggleFocus( event ) {
		var self = this;
		while ( self && ! self.classList.contains( 'menu' ) ) {
			if ( 'li' === self.tagName.toLowerCase() ) {
				if ( 'focus' === event.type ) {
					self.classList.add( 'focus' );
				} else {
					self.classList.remove( 'focus' );
				}
			}
			self = self.parentElement;
		}
	}
}() );
