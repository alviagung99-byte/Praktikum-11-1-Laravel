import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import React from 'react';
import '../css/app.css';
const pages = import.meta.glob('./Pages/**/*.tsx');
createInertiaApp({
  resolve: async (name) => {
    const direct = `./Pages/${name}.tsx`;
    if (pages[direct]) return (await pages[direct]()).default;
    const module = name.split('/')[0];
    const path = `../../app/Modules/${module}/resources/js/Pages/${name.split('/').slice(1).join('/')}.tsx`;
    const dynamic = import.meta.glob('../../app/Modules/*/resources/js/Pages/**/*.tsx');
    if (dynamic[path]) return (await dynamic[path]()).default;
    throw new Error(`Halaman Inertia tidak ditemukan: ${name}`);
  },
  setup({ el, App, props }) { createRoot(el).render(<App {...props} />); },
});
