import { cp, mkdir, readFile, writeFile } from 'node:fs/promises';

// Pages only needs Node. The committed HTML is rendered locally by npm run export.
const manifest = JSON.parse(await readFile('public/build/manifest.json', 'utf8'));
const assets = {
    __DISPLAY_FONT__: manifest['resources/fonts/lilita-one.woff2'].file,
    __STYLES__: manifest['resources/css/app.css'].file,
    __SCRIPT__: manifest['resources/js/app.js'].file,
};

await mkdir('dist', { recursive: true });
for (const path of ['images', 'favicon.svg', 'build/assets']) {
    await cp('public/' + path, 'dist/' + path, { recursive: true });
}

for (const page of ['index', '404']) {
    let html = await readFile('resources/pages/' + page + '.html', 'utf8');
    for (const [placeholder, file] of Object.entries(assets)) {
        html = html.replaceAll(placeholder, '/build/' + file);
    }
    await writeFile('dist/' + page + '.html', html);
}
