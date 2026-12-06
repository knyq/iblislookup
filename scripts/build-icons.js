// Rasterizes the SVG brand icon into the PNG variants used for favicons and OpenGraph.
// Usage: npm run icons
import { readFileSync, writeFileSync } from 'node:fs';
import { Resvg } from '@resvg/resvg-js';

const svg = readFileSync('public/images/branding/icon.svg');
const targets = [
    ['public/images/branding/icon.png', 512],
    ['public/images/branding/favicon/favicon.png', 192],
];

for (const [path, size] of targets) {
    const png = new Resvg(svg, { fitTo: { mode: 'width', value: size } }).render().asPng();
    writeFileSync(path, png);
    console.log(`${path} (${size}px)`);
}
