'use strict';

const gulp = require('gulp');
const uglify = require('gulp-uglify');
const plumber = require('gulp-plumber');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const sass = require('gulp-sass')(require('sass'));
const rename = require('gulp-rename');
const ts = require('gulp-typescript');

function settingCss() {
    return gulp
        .src('./scss/setting.scss')
        .pipe(plumber())
        .pipe(sass({ outputStyle: 'compressed' }).on('error', sass.logError))
        .pipe(rename({ suffix: '.min' }))
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(gulp.dest('./build/css/'));
}

function css() {
    return gulp
        .src('./scss/app.scss')
        .pipe(plumber())
        .pipe(sass({ outputStyle: 'compressed' }).on('error', sass.logError))
        .pipe(rename('app.css'))
        .pipe(postcss([autoprefixer(), cssnano()]))
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/css/'));
}

function images() {
    return gulp.src('./images/*.{png,jpg,gif,svg}').pipe(gulp.dest('./build/images/'));
}

function fonts() {
    return gulp.src('./fonts/*').pipe(gulp.dest('./build/fonts/'));
}

// Transpile, concatenate and minify scripts
function typescripts() {
    return gulp
        .src(['./ts/types.d.ts', './ts/extensions/*.ts', './ts/app.ts', './ts/modules/*.ts'])
        .pipe(
            ts({
                noImplicitAny: true,
                outFile: 'app.js',
                target: 'es5',
                lib: ['es2015', 'dom'],
            })
        )
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/js/'));
}

function setting() {
    return gulp
        .src(['./ts/types.d.ts', './ts/setting.ts'])
        .pipe(plumber())
        .pipe(
            ts({
                noImplicitAny: true,
                outFile: 'setting.js',
                target: 'es5',
                lib: ['es2015', 'dom'],
            })
        )
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('./build/js/'));
}

// Watch files
function watchFiles() {
    gulp.watch(['./ts/**/*.ts', '!./ts/setting.ts'], gulp.series(typescripts));
    gulp.watch(
        ['./scss/app.scss', './scss/modules/*', './scss/templates/*', './scss/utilities/*'],
        gulp.series(css)
    );
    gulp.watch(['./scss/setting.scss'], gulp.series(settingCss));
    gulp.watch(['./ts/types.d.ts', './ts/setting.ts'], gulp.series(setting));
}

// Define complex tasks
const js = gulp.series(typescripts);
const build = gulp.parallel(css, js, images, settingCss, setting, fonts);
const watch = gulp.parallel(watchFiles);
const dev = gulp.series(build, watch);

exports.css = css;
exports.js = js;
exports.build = build;
exports.watch = watch;
exports.dev = dev;
exports.default = build;
