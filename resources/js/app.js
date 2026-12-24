import '../css/explorer.css';
import { bootExplorer } from './explorer.js';

const root = document.querySelector('#dependency-explorer');

if (root) {
    bootExplorer(root).catch((error) => {
        console.error(error);
        const fallback = document.querySelector('#graph-fallback');
        if (fallback) {
            fallback.textContent = 'Could not load the dependency data. Check the LibreNMS logs.';
            fallback.classList.remove('hidden');
        }
    });
}
