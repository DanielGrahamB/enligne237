( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		var copyButton = event.target.closest( '.enligne-copy-sku' );
		if ( copyButton ) {
			var value = copyButton.getAttribute( 'data-copy' );
			if ( value && navigator.clipboard ) {
				navigator.clipboard.writeText( value ).then( function () {
					var original = copyButton.textContent;
					copyButton.textContent = window.Enligne237.copiedLabel;
					window.setTimeout( function () { copyButton.textContent = original; }, 1600 );
				} );
			}
		}

		var thumb = event.target.closest( '.enligne-product-summary__thumbs img' );
		if ( thumb ) {
			var main = document.querySelector( '.enligne-product-summary__main-image img' );
			if ( main ) {
				var previousSrc = main.src;
				var previousSrcset = main.srcset;
				main.src = thumb.src;
				main.srcset = thumb.srcset;
				thumb.src = previousSrc;
				thumb.srcset = previousSrcset;
			}
		}
	} );
}() );

