const mix = require('laravel-mix');

// Laravel Mix: исходники в resources, результат в public (требование ЛР 3)
mix.js('resources/js/index.js', 'public/js')
   .sass('resources/scss/styles.scss', 'public/css');

if (mix.inProduction()) {
  mix.version();
}
