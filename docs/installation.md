# Installation

Install the package with Composer:

```bash
composer require bjnstnkvc/form-components
```

Laravel registers its service provider on its own, and the components render straight away. Their behaviour, such as
revealing a password, clearing a search or hiding errors as you type, runs on [Alpine.js](https://alpinejs.dev), which
your app provides.

## Install command

Register each field's Alpine data with:

```bash
php artisan form-components:install
```

The command registers the data in the script that starts Alpine, which is usually `resources/js/app.js`. If Livewire
brings Alpine to your app, it registers them once Alpine starts instead. If your app has no Alpine yet, it adds Alpine
to `package.json` and starts it in `resources/js/app.js`. Components you left out of the `components` config value are
skipped, and running it again only adds what is missing.

Rebuild your scripts afterwards:

```bash
npm install && npm run build
```

## Registering scripts by hand

Each field keeps its Alpine data in its own script, and `resources/js/index.js` exports them all under their file names.
Register the fields you use in `resources/js/app.js`:

```js
import Alpine from 'alpinejs';
import * as form from '../../vendor/bjnstnkvc/form-components/src/resources/js/index.js';

Alpine.data('form_password', form.password);
Alpine.data('form_search', form.search);

Alpine.start();
```

If Livewire brings Alpine to your app, register them once it starts instead:

```js
import * as form from '../../vendor/bjnstnkvc/form-components/src/resources/js/index.js';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('form_password', form.password);
});
```

| Component | Export     | Alpine data      |
|-----------|------------|------------------|
| Checkbox  | `checkbox` | `form_checkbox`  |
| Date      | `date`     | `form_date`      |
| DateTime  | `dateTime` | `form_date_time` |
| Email     | `email`    | `form_email`     |
| File      | `file`     | `form_file`      |
| Input     | `input`    | `form_input`     |
| Password  | `password` | `form_password`  |
| Radio     | `radio`    | `form_radio`     |
| Search    | `search`   | `form_search`    |
| Select    | `select`   | `form_select`    |
| Textarea  | `textarea` | `form_textarea`  |
| Time      | `time`     | `form_time`      |

A field without its Alpine data still renders and submits. Only its behaviour is missing.

## Styles

Pages that render a component load its stylesheet on their own. The package serves the stylesheet and links it at the
start of the page's `<head>`, so your own styles come after it and win. There is nothing to publish and no tag to add.

If your app sets a Content Security Policy nonce with `Vite::useCspNonce()`, the link carries it, so a strict
`style-src` keeps working.

To place the stylesheet yourself, set `inject_styles` to `false` in `form_components.php` and add the following Blade
directive to your layout:

```blade
@componentStyles
```

This links the minified stylesheet. Link the readable one instead with:

```blade
@componentStyles('full')
```

A page that uses the directive is never given a second copy, so you can also keep injection on and use the directive
where a component only appears later, e.g. when Livewire adds it after the page loads.

## Livewire

Bind a field to a Livewire property with `wire:model` and leave out its name. The field takes its name, id and title
from the property and shows the property's validation messages, nested properties and form objects included:

```blade
<x-form::input wire:model="profile.firstName" />
```

See [Livewire](../src/Components/Input/docs/README.md#livewire) in the Input docs for how the name, id and title are
worked out.

## AI assistants

The package ships guidelines and a `form-components-development` skill for [Laravel Boost](https://github.com/laravel/boost),
so AI assistants write forms with the components instead of guessing at them. Boost offers them when you install it or
run its update command:

```bash
php artisan boost:install
```

```bash
php artisan boost:update
```
