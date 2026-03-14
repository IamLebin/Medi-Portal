const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.ts('frontend/src/main.tsx', 'js/app.js')
    .react()
    .postCss('frontend/src/index.css', 'public/css/app.css', [
        require('tailwindcss')({ config: './frontend/tailwind.config.cjs' }),
        require('autoprefixer'),
    ])
    .webpackConfig({
        resolve: {
            extensions: ['.js', '.jsx', '.ts', '.tsx'],
        },
    })
    .setPublicPath('public')
    .version();
