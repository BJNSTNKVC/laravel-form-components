# Configuration

Publish the config file with:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\FormComponents\FormComponentsServiceProvider" --tag=form-config
```

This copies `form_components.php` to your `config` directory. Most values set a default that a component's own
attribute overrides, so the config decides how fields look across your app and an attribute changes a single field.

## Values

| Value                 | Default     | Description                                                                         |
|-----------------------|-------------|-------------------------------------------------------------------------------------|
| `components`          | Every one   | Components to register, keyed by tag name. Leave one out to skip it.                |
| `inject_styles`       | `true`      | Whether pages rendering a component link its stylesheet on their own.               |
| `prefix`              | `form`      | Prefix of the component tags, as in `<x-form::input>`.                              |
| `separator`           | `::`        | Separator between the prefix and the name, `-` giving `<x-form-input>`.             |
| `label_type`          | `column`    | Where a field's title sits: `column`, `row` or `floating`.                          |
| `border`              | `bottom`    | Border of a field: `bottom` or `full`.                                              |
| `radius`              | `rounded-s` | Corners of a full border: `squared`, `rounded-s` or `rounded`.                      |
| `icon`                | `true`      | Whether fields show their icon.                                                     |
| `position`            | `center`    | Where checkboxes and radios sit: `left` or `center`.                                |
| `switch`              | `true`      | Whether checkboxes and radios are drawn as switches.                                |
| `button_radius`       | `rounded`   | Corners of a button: `squared`, `rounded-s`, `rounded-m` or `rounded`.              |
| `invalidated_title`   | `false`     | Whether a field's title takes the error colour while the field is invalid.          |
| `password_visibility` | `true`      | Whether the Password field has a button that shows the password.                    |
| `search_clearing`     | `true`      | Whether the Search field has a button that clears it.                               |
| `auto_expand`         | `false`     | Whether a Textarea grows to fit its text.                                           |
| `interactive`         | `false`     | Whether a field's error hides while it holds a value.                               |
| `image_formats`       | Common ones | File extensions of icons rendered as an `<img>`. Other SVG files are inlined.       |
| `icons`               | Per field   | Icon of each field, as markup, an image or an SVG file.                             |

Each component's docs list the attributes that override these values.

> **Note:** If your app caches its config, run `php artisan config:clear` after you change it.

## Translations

Text the components show on their own, such as the names screen readers announce for the Password visibility and
Search clear buttons, comes from the package's translation files. Publish them with:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\FormComponents\FormComponentsServiceProvider" --tag=form-lang
```

This copies them to `lang/vendor/form-components`, where you can change the English text or add a folder for each
language your app uses, e.g. `lang/vendor/form-components/de/password.php`.

| File           | Key      | English         |
|----------------|----------|-----------------|
| `file.php`     | `chosen` | `:count files`  |
| `password.php` | `show`   | `Show password` |
| `password.php` | `hide`   | `Hide password` |
| `search.php`   | `clear`  | `Clear search`  |
