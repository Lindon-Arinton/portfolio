# Lindon Arinton — Portfolio

Plain PHP + CSS + vanilla JS, no framework. PHP is only used as a template:
`build.php` turns it into a static site in `public/`, which is what Vercel serves.

## Run locally

```bash
php -S 127.0.0.1:8000
```

Then open http://127.0.0.1:8000. With XAMPP, use `C:\xampp\php\php.exe` in place of `php`.

## Edit content

All text lives in `includes/data.php`. Project images go in `assets/img/`; set each project's `image` to the file path.

## Contact form

The form sends messages through [Web3Forms](https://web3forms.com), which emails them to you.
Get a free access key there and paste it into `web3forms_key` in `includes/data.php`.
The key is designed to be public, so it's fine in the page source.

## Deploy (Vercel)

1. Rebuild the static site after any change:

   ```bash
   php build.php
   ```

2. Commit and push, including the `public/` folder. Vercel redeploys automatically.

`vercel.json` tells Vercel to serve `public/` as-is with no build step, because Vercel's build servers don't have PHP.
If you delete or rename a file in `assets/`, delete it from `public/assets/` too, because the build only adds and overwrites files.

## Structure

```
index.php              page markup
build.php              renders index.php to public/ for deployment
includes/data.php      site content
includes/functions.php escaping, icons, section heading helpers
assets/css/style.css   styles
assets/js/main.js      menu, scroll effects, animations, contact form
assets/video/          intro video
public/                built site (generated; deployed to Vercel)
vercel.json            Vercel settings
```
