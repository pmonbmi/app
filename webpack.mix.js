const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js') .vue() .sourceMaps() .styles('resources/css/app.css', 'public/css/app.css');
mix.js('resources/js/status.js', 'public/js') .vue() .sourceMaps() .styles('resources/css/status.css', 'public/css/status.css');
mix.js('resources/js/auth.js', 'public/js') .vue() .sourceMaps() .styles('resources/css/auth.css', 'public/css/auth.css');

mix.styles([
    'resources/assets/css/bootstrap.min.css',
    'resources/assets/css/icons.min.css',
    'resources/assets/css/app.min.css',
    'resources/assets/css/custom.min.css',
], 'public/css/all.css');

mix.copyDirectory('resources/assets/fonts', 'public/fonts');

mix.scripts([
    'resources/assets/libs/bootstrap/js/bootstrap.bundle.min.js',
    'resources/assets/libs/simplebar/simplebar.min.js',
    'resources/assets/libs/node-waves/waves.min.js',
    'resources/assets/libs/feather-icons/feather.min.js',
    'resources/assets/js/pages/plugins/lord-icon-2.1.0.js',
    'resources/assets/js/plugins.js',
    'resources/assets/js/app.js',
], 'public/js/all.js');
mix.styles([
    'resources/assets/plugins/jqGrid/ui.jqgrid-bootstrap5.css',
    'resources/assets/plugins/jqGrid/ui.multiselect.css',
], 'public/css/plugins.css');
mix.scripts([
    'resources/assets/plugins/jqGrid/jquery.jqGrid.min.js',
    'resources/assets/plugins/jqGrid/grid.locale-en.js',
    'resources/assets/plugins/jqGrid/ui.multiselect.js',
    'resources/assets/plugins/jqGrid/pdfmake.min.js',
    'resources/assets/plugins/jqGrid/jszip.min.js',
    'resources/assets/plugins/jqGrid/vfs_fonts.js',
], 'public/js/plugins.js');


if (mix.inProduction()) {
    mix.version();
}