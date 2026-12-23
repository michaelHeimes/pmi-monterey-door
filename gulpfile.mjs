/**
 * Trailhead Theme Build System
 */
import gulp from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import postcss from 'gulp-postcss';
import autoprefixer from 'autoprefixer';
import rename from 'gulp-rename';
import browserSync from 'browser-sync';
import esbuild from 'gulp-esbuild';
import fs from 'fs';
import { rimraf } from 'rimraf';
import path from 'node:path';

const sass = gulpSass(dartSass);
const server = browserSync.create();
const pkg = JSON.parse(fs.readFileSync('./package.json', 'utf8'));

// Flag to check if we are running 'build' or 'default/watch'
const isProd = process.argv.includes('build');

const paths = {
    scss: {
        src: 'source/scss/style.scss',
        watch: 'source/scss/**/*.scss',
        dest: 'dist/css/'
    },
    js: {
        src: 'source/js/app.js',
        watch: 'source/js/**/*.js',
        dest: 'dist/js/'
    },
    blocks: {
        root: 'blocks',
        scss: 'blocks/**/*.scss',
        js: 'blocks/*/script.js',
        php: 'blocks/**/*.php',
        json: 'blocks/*/block.json'
    },
    php: '**/*.php',
    dist: 'dist'
};

function getBlockDirectories() {
    if (!fs.existsSync(paths.blocks.root)) return [];

    return fs.readdirSync(paths.blocks.root, {
        withFileTypes: true
    })
        .filter(entry => entry.isDirectory())
        .map(entry => path.join(paths.blocks.root, entry.name))
        .filter(dir => fs.existsSync(path.join(dir, 'block.json')));
}

export const clean = () => rimraf(paths.dist);

/**
 * Optimized Styles Task
 */
export function styles() {
    return gulp.src(paths.scss.src, { sourcemaps: !isProd })
        .pipe(sass({
            loadPaths: ['node_modules'],
            style: isProd ? 'compressed' : 'expanded'
        }).on('error', sass.logError))
        .pipe(postcss([autoprefixer()]))
        .pipe(rename(`bundle.${pkg.version}.min.css`))
        .pipe(gulp.dest(paths.scss.dest, { sourcemaps: '.' }))
        .pipe(server.stream());
}

/**
 * Block Styles
 */
export async function blockStyles() {
    const blocks = getBlockDirectories();

    await Promise.all(
        blocks.map(block => {
            const src = path.join(block, 'style.scss');

            if (!fs.existsSync(src)) return Promise.resolve();

            return new Promise((resolve, reject) => {
                gulp.src(src, { sourcemaps: true })
                    .pipe(sass({
                        loadPaths: [
                            'node_modules',
                            'source/scss'
                        ],
                        style: isProd ? 'compressed' : 'expanded'
                    }))
                    .pipe(postcss([autoprefixer()]))
                    .pipe(rename('style.min.css'))
                    .pipe(gulp.dest(path.join(block, 'dist'), {
                        sourcemaps: '.'
                    }))
                    .on('finish', resolve)
                    .on('error', reject);
            });
        })
    );
}

export function scripts() {
  return gulp.src(paths.js.src)
    .pipe(esbuild({
      outfile: `bundle.${pkg.version}.min.js`,
      bundle: true,
      minify: isProd, // Only minify JS in production
      sourcemap: true,
      target: 'es2015',
      loader: { '.js': 'js' },
    }))
    .pipe(gulp.dest(paths.js.dest))
    .pipe(server.stream());
}


/**
 * Block Scripts
 */
export async function blockScripts() {
    const blocks = getBlockDirectories();

    await Promise.all(
        blocks.map(block => {
            const src = path.join(block, 'script.js');

            if (!fs.existsSync(src)) return Promise.resolve();

            return new Promise((resolve, reject) => {
                gulp.src(src)
                    .pipe(esbuild({
                        outfile: 'script.min.js',
                        bundle: true,
                        minify: isProd,
                        sourcemap: true,
                        target: 'es2015'
                    }))
                    .pipe(gulp.dest(path.join(block, 'dist')))
                    .on('finish', resolve)
                    .on('error', reject);
            });
        })
    );
}

export function bumpWP(cb) {
  const stylePath = './style.css';
  if (fs.existsSync(stylePath)) {
    let content = fs.readFileSync(stylePath, 'utf8');
    content = content.replace(/(Version:\s*)(.*)/, `$1${pkg.version}`);
    fs.writeFileSync(stylePath, content);
  }
  cb();
}

export function manifest(cb) {
  if (!fs.existsSync(paths.dist)) { fs.mkdirSync(paths.dist); }
  const data = {
    js: `bundle.${pkg.version}.min.js`,
    css: `bundle.${pkg.version}.min.css`
  };
  fs.writeFileSync(`${paths.dist}/manifest.json`, JSON.stringify(data, null, 2));
  cb();
}

export function watch() {
    server.init({
        proxy: 'http://trailhead.local',
        notify: false,
        open: false
    });

    gulp.watch(
        paths.scss.watch,
        gulp.parallel(styles, blockStyles)
    );

    gulp.watch(
        paths.blocks.scss,
        gulp.series(blockStyles, reload)
    );

    gulp.watch(paths.js.watch, scripts);

    gulp.watch(
        paths.blocks.js,
        gulp.series(blockScripts, reload)
    );

    gulp.watch(paths.php).on('change', server.reload);
    gulp.watch(paths.blocks.json).on('change', server.reload);
}

function reload(cb) {
    server.reload();
    cb();
}

export const build = gulp.series(
    clean,
    gulp.parallel(
        styles,
        scripts,
        blockStyles,
        blockScripts
    ),
    gulp.parallel(bumpWP, manifest)
);

export default gulp.series(build, watch);
