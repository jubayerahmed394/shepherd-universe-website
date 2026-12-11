/**
 * "Save article" toggle for logged-in members (Shepherd Core).
 * Expects window.suSaved = { root, nonce, saved, save, error }.
 */
( function () {
	const cfg = window.suSaved;
	if ( ! cfg ) {
		return;
	}
	document.querySelectorAll( 'button.su-save[data-post]' ).forEach( ( btn ) => {
		btn.disabled = false;
		btn.removeAttribute( 'aria-disabled' );
		btn.addEventListener( 'click', async () => {
			const saved = btn.getAttribute( 'aria-pressed' ) === 'true';
			btn.disabled = true;
			try {
				const res = await fetch( cfg.root + btn.dataset.post, {
					method: saved ? 'DELETE' : 'POST',
					headers: { 'X-WP-Nonce': cfg.nonce },
					credentials: 'same-origin',
				} );
				if ( ! res.ok ) {
					throw new Error( res.status );
				}
				const data = await res.json();
				btn.setAttribute( 'aria-pressed', String( data.saved ) );
				btn.textContent = data.saved ? cfg.saved : cfg.save;
			} catch ( e ) {
				btn.textContent = cfg.error;
			} finally {
				btn.disabled = false;
			}
		} );
	} );
} )();
