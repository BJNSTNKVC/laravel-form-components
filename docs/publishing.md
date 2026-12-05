# Publishing Components

When a component needs more than its options allow, copy it into your app and change it freely:

```bash
php artisan components:publish Password
```

Pass the components you want, or nothing to copy them all. Each one is copied as:

| File   | Copied to                                            |
|--------|------------------------------------------------------|
| Class  | `app/View/Components/Form/Password.php`              |
| View   | `resources/views/components/form/password.blade.php` |
| Script | `resources/js/components/form/password.js`           |

The command publishes `form_components.php` if your app has none yet and points the component at its copy there, so
`<x-form::password>` renders your copy while the other components keep coming from the package. If your app already
registers the component with Alpine, the registration switches to the copied script:

```js
import formPassword from './components/form/password.js';

Alpine.data('form_password', formPassword);
```

Run `npm run build` afterwards to bundle it. `php artisan form-components:install` registers copied scripts the same
way. An existing copy is kept unless you pass `--force`.

The copied view keeps its `fc:` classes, which the package stylesheet already styles. Style what you add with your
app's own classes, as `fc:` classes the package doesn't use aren't in its stylesheet.

## Restoring

Switch copied components back to the package ones with:

```bash
php artisan components:restore Password
```

Pass the components you want, or nothing to restore every copied one. The config and the Alpine registration point
at the package again, and the copied files stay in place unless you pass `--delete`:

```bash
php artisan components:restore Password --delete
```

> **Note:** If your app caches its config, run `php artisan config:clear` after you publish or restore components.
