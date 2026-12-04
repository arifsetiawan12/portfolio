# Arif Setiawan Portfolio

Static React portfolio built with Vite. No PHP runtime, database, or admin panel is required to deploy the site.

## Local development

```sh
npm install
npm run dev
```

## Production build

```sh
npm run build
```

Vite writes the deployable static site to `dist/`.

## Deploy to Vercel

Import the repository into Vercel and use the project root as the root directory. The Vercel configuration builds with `npm run build`, serves `dist/`, and routes page URLs back to the React entry point.
