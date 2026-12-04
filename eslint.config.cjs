/**
 * ESLint flat config.
 *
 * Extends the @wordpress/scripts default config, but resolves imports with the
 * Node resolver (plain JS/JSX project) instead of the TypeScript resolver.
 */

const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

const importResolver = {
	node: {
		extensions: [ '.js', '.jsx' ],
	},
};

module.exports = defaultConfig.map( ( config ) =>
	config.settings?.[ 'import/resolver' ]
		? {
				...config,
				settings: {
					...config.settings,
					'import/resolver': importResolver,
				},
		  }
		: config
);
