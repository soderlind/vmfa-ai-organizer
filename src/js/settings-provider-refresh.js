/**
 * Provider model refresh scripts for Ollama and Exo AI providers.
 *
 * Reads configuration from window.vmfaProviderConfig.
 *
 * @package
 * @since 1.1.1
 */
( function () {
	const config = window.vmfaProviderConfig || {};

	// Ollama model refresh.
	function refreshOllamaModels() {
		const ollamaUrlField = document.getElementById( 'vmfa_ollama_url' );

		const endpoint = ollamaUrlField ? ollamaUrlField.value.trim() : '';
		if ( ! endpoint ) {
			// eslint-disable-next-line no-alert -- Simple admin feedback.
			window.alert(
				config.i18n.enterOllamaUrl ||
					'Please enter the Ollama URL first.'
			);
			return;
		}

		const ollamaModelField = document.getElementById( 'vmfa_ollama_model' );
		const ollamaRefreshBtn = document.getElementById(
			'vmfa-ollama-refresh-models'
		);

		if ( ollamaRefreshBtn ) {
			ollamaRefreshBtn.disabled = true;
		}

		fetch( config.ollamaModelsUrl || '', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce || '',
			},
			body: JSON.stringify( { endpoint } ),
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( data ) {
				if (
					data.models &&
					Array.isArray( data.models ) &&
					ollamaModelField
				) {
					const currentValue = ollamaModelField.value;
					ollamaModelField.innerHTML = '';

					if ( data.models.length === 0 ) {
						const opt = document.createElement( 'option' );
						opt.value = '';
						opt.textContent =
							config.i18n.noModels || '— No models available —';
						ollamaModelField.appendChild( opt );
					} else {
						data.models.forEach( function ( model ) {
							const opt = document.createElement( 'option' );
							opt.value = model.id || model;
							opt.textContent = model.name || model.id || model;
							if ( opt.value === currentValue ) {
								opt.selected = true;
							}
							ollamaModelField.appendChild( opt );
						} );
					}
				} else if ( data.error ) {
					// eslint-disable-next-line no-alert -- Simple admin feedback.
					window.alert(
						( config.i18n.fetchFailed ||
							'Failed to fetch models:' ) +
							' ' +
							data.error
					);
				}
			} )
			.catch( function ( e ) {
				// eslint-disable-next-line no-alert -- Simple admin feedback.
				window.alert(
					( config.i18n.fetchFailed || 'Failed to fetch models:' ) +
						' ' +
						e.message
				);
			} )
			.finally( function () {
				if ( ollamaRefreshBtn ) {
					ollamaRefreshBtn.disabled = false;
				}
			} );
	}

	// Exo health check.
	function checkExoHealth() {
		const exoEndpointField = document.getElementById( 'vmfa_exo_endpoint' );
		const exoHealthIndicator = document.getElementById(
			'vmfa-exo-health-indicator'
		);

		const endpoint = exoEndpointField ? exoEndpointField.value.trim() : '';
		if ( ! endpoint ) {
			if ( exoHealthIndicator ) {
				exoHealthIndicator.textContent = '';
			}
			return;
		}

		if ( exoHealthIndicator ) {
			exoHealthIndicator.textContent = '\u23F3';
		}

		fetch( config.exoHealthUrl || '', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce || '',
			},
			body: JSON.stringify( { endpoint } ),
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( data ) {
				if ( exoHealthIndicator ) {
					exoHealthIndicator.textContent =
						data.status === 'ok' ? '\u2705' : '\u274C';
					exoHealthIndicator.title =
						data.status === 'ok'
							? 'Connected'
							: data.message || 'Connection failed';
				}
			} )
			.catch( function ( e ) {
				if ( exoHealthIndicator ) {
					exoHealthIndicator.textContent = '\u274C';
					exoHealthIndicator.title =
						'Connection failed: ' + e.message;
				}
			} );
	}

	// Exo model refresh.
	function refreshExoModels() {
		const exoEndpointField = document.getElementById( 'vmfa_exo_endpoint' );

		const endpoint = exoEndpointField ? exoEndpointField.value.trim() : '';
		if ( ! endpoint ) {
			// eslint-disable-next-line no-alert -- Simple admin feedback.
			window.alert(
				config.i18n.enterExoUrl ||
					'Please enter the Exo endpoint first.'
			);
			return;
		}

		const exoModelField = document.getElementById( 'vmfa_exo_model' );
		const exoRefreshBtn = document.getElementById(
			'vmfa-exo-refresh-models'
		);

		if ( exoRefreshBtn ) {
			exoRefreshBtn.disabled = true;
		}

		fetch( config.exoModelsUrl || '', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce || '',
			},
			body: JSON.stringify( { endpoint } ),
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( data ) {
				if (
					data.models &&
					Array.isArray( data.models ) &&
					exoModelField
				) {
					const currentValue = exoModelField.value;
					exoModelField.innerHTML = '';

					if ( data.models.length === 0 ) {
						const opt = document.createElement( 'option' );
						opt.value = '';
						opt.textContent =
							config.i18n.noModels || '— No models available —';
						exoModelField.appendChild( opt );
					} else {
						data.models.forEach( function ( model ) {
							const opt = document.createElement( 'option' );
							opt.value = model.id || model;
							opt.textContent = model.name || model.id || model;
							if ( opt.value === currentValue ) {
								opt.selected = true;
							}
							exoModelField.appendChild( opt );
						} );
					}

					checkExoHealth();
				} else if ( data.error ) {
					// eslint-disable-next-line no-alert -- Simple admin feedback.
					window.alert(
						( config.i18n.fetchFailed ||
							'Failed to fetch models:' ) +
							' ' +
							data.error
					);
				}
			} )
			.catch( function ( e ) {
				// eslint-disable-next-line no-alert -- Simple admin feedback.
				window.alert(
					( config.i18n.fetchFailed || 'Failed to fetch models:' ) +
						' ' +
						e.message
				);
			} )
			.finally( function () {
				if ( exoRefreshBtn ) {
					exoRefreshBtn.disabled = false;
				}
			} );
	}

	// Bind event listeners.
	const ollamaRefreshBtn = document.getElementById(
		'vmfa-ollama-refresh-models'
	);
	const exoCheckBtn = document.getElementById( 'vmfa-exo-check-connection' );
	const exoRefreshBtn = document.getElementById( 'vmfa-exo-refresh-models' );

	if ( ollamaRefreshBtn ) {
		ollamaRefreshBtn.addEventListener( 'click', refreshOllamaModels );
	}
	if ( exoCheckBtn ) {
		exoCheckBtn.addEventListener( 'click', checkExoHealth );
	}
	if ( exoRefreshBtn ) {
		exoRefreshBtn.addEventListener( 'click', refreshExoModels );
	}
} )();
