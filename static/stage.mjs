import { copyFile, mkdir, rm } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname(fileURLToPath(import.meta.url));
const output = resolve(root, 'dist');
const siteFiles = ['index.html', '404.html', 'site.css'];
const publicAssets = [
    'robots.txt',
    'images/cambodia-india-vishnu-logo.jpeg',
    'images/samples/hero-poster.svg',
    'videos/gemini-generated-video.mp4',
    'tours/thanjavur-brihadeeswarar.html',
];

await rm(output, { recursive: true, force: true });

for (const [source, files] of [['site', siteFiles], ['../public', publicAssets]]) {
    for (const file of files) {
        const destination = resolve(output, file);
        await mkdir(dirname(destination), { recursive: true });
        await copyFile(resolve(root, source, file), destination);
    }
}
