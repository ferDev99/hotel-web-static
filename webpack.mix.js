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

// mix.js('resources/js/components/card-gallery.js', 'public/assets/js/components');

// mix.sass('resources/scss/components/card-gallery.scss', 'public/assets/css/components');

mix.js('resources/js/layout/navbar.js', 'public/js/layout');
mix.js('resources/js/pages/home/view.js', 'public/js/pages/home');
mix.js('resources/js/pages/rooms/list.js', 'public/js/pages/rooms');
mix.js('resources/js/pages/rooms/view.js', 'public/js/pages/rooms');
mix.js('resources/js/pages/checkout/view.js', 'public/js/pages/checkout');