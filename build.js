// build.js
// Builds the styles and scripts, then keeps watching the source files and rebuilds on changes.
// Run with "npm run build". Stop with Ctrl+C. "npm run build:once" builds without watching.
const esbuild = require('esbuild');
const { sassPlugin } = require('esbuild-sass-plugin');
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');

const watchMode = !process.argv.includes('--once');

/**
 * Adds the vendor prefixes for the browsers in "browserslist" of package.json
 */
const prefixCss = async (css) => {
    const result = await postcss([autoprefixer]).process(css, { from: undefined });
    return result.css;
};

/**
 * Logs every finished build, so it's visible in the terminal that the watcher is active
 */
const logBuild = (name) => ({
    name: 'log-build',
    setup(build) {
        build.onEnd((result) => {
            const time = new Date().toLocaleTimeString();
            const errorCount = result.errors.length;
            if (errorCount > 0) {
                console.log(`[${time}] ${name}: failed with ${errorCount} error(s)`);
                return;
            }
            console.log(`[${time}] ${name}: built`);
        });
    },
});

async function main() {
    // Readable stylesheet, loaded by the plugin
    const styles = await esbuild.context({
        entryPoints: { 'sesm-main': 'style/sesm-main.scss' },
        outdir: 'style',
        bundle: true,
        minify: false,
        sourcemap: true,
        plugins: [sassPlugin({ transform: prefixCss }), logBuild('style/sesm-main.css')],
    });

    // Minified stylesheet
    const stylesMin = await esbuild.context({
        entryPoints: { 'sesm-main': 'style/sesm-main.scss' },
        outdir: 'style',
        bundle: true,
        minify: true,
        sourcemap: true,
        outExtension: { '.css': '.min.css' },
        plugins: [sassPlugin({ transform: prefixCss }), logBuild('style/sesm-main.min.css')],
    });

    // Minified main script. The modules in scripts/modules/ are loaded with import() and are not built.
    const scripts = await esbuild.context({
        entryPoints: ['scripts/sesm-app.js'],
        outdir: 'scripts',
        minify: true,
        sourcemap: true,
        outExtension: { '.js': '.min.js' },
        plugins: [logBuild('scripts/sesm-app.min.js')],
    });

    const contexts = [styles, stylesMin, scripts];
    await Promise.all(contexts.map((ctx) => ctx.rebuild()));
    console.log('Initial build complete');

    if (!watchMode) {
        await Promise.all(contexts.map((ctx) => ctx.dispose()));
        return;
    }

    await Promise.all(contexts.map((ctx) => ctx.watch()));
    console.log('Watching for changes... (Ctrl+C to stop)');
}

main().catch(() => process.exit(1));
