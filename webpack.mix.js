const mix = require('laravel-mix');

// JavaScript va CSS fayllarni kompilyatsiya qilish
mix
    .js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .postCss('resources/css/tailwind.css', 'public/css', [
        require('tailwindcss'),
    ]);
