module.exports = [
	{
		ignores: [
			'vendor/**',
			'node_modules/**',
			'eslint.config.js'
		]
	},
	{
		files: ['styles/**/*.js', 'adm/style/**/*.js'],
		languageOptions: {
			ecmaVersion: 2021,
			sourceType: 'script',
			globals: {
				window: 'readonly',
				document: 'readonly',
				console: 'readonly',
				setTimeout: 'readonly',
				clearTimeout: 'readonly',
				fetch: 'readonly',
				FormData: 'readonly',
				jQuery: 'readonly',
				phpbb: 'readonly'
			}
		},
		rules: {
			'semi': ['error', 'always'],
			'quotes': ['error', 'single'],
			'no-unused-vars': ['warn', { 'vars': 'all', 'args': 'after-used', 'ignoreRestSiblings': false }],
			'no-undef': 'error',
			'eqeqeq': ['error', 'always'],
			'curly': 'error',
			'no-console': 'warn'
		}
	}
];
