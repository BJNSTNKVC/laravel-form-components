# Upgrading to 2.0

Version 2.0 rebuilds every component: they bring their own stylesheet, run their behaviour on Alpine.js and live in new
namespaces. Most forms keep rendering as written, but the setup around them changes. Work through the steps in order,
then check the component changes for the fields your app uses.

## Requirements

2.0 needs:

- PHP 8.3 or later
- Laravel 12 or 13
- [Alpine.js](https://alpinejs.dev), which the install command adds if your app has none

Update the package with:

```bash
composer require bjnstnkvc/form-components:^2.0
```

## Config

If you published `form_components.php`, its `components` value still names the 1.x classes, which no longer exist.
Note the values you changed, then publish the config again over your copy:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\FormComponents\FormComponentsServiceProvider" --tag=form-config --force
```

Apply your values to the new file. Every value keeps its name and meaning, except for these:

| Value           | Change                                                                                  |
|-----------------|-----------------------------------------------------------------------------------------|
| `components`    | Classes moved to new namespaces, listed under [Classes and views](#classes-and-views).  |
| `publish_path`  | Removed, as the package serves its own stylesheet.                                      |
| `inject_styles` | Added. Whether pages rendering a component link its stylesheet on their own.            |

To keep your file instead, swap each class in `components` for its new name and remove `publish_path`.

## Published components

Copies made with `components:publish` in 1.x were written for its markup and stylesheet, so they don't pick up 2.0's
styles or behaviour. Set aside any changes you made to them, then delete them:

```bash
php artisan components:restore --delete
```

On Linux and macOS, 1.x wrote these copies to backslash-named files and folders, such as
`App\View\Components\Form\Input.php` in your project root and `views\components\form\input.blade.php` in `resources`.
Delete those by hand.

Copy the components you need again and apply your changes to the new copies:

```bash
php artisan components:publish Password
```

See [publishing components](publishing.md) for what the command copies now.

## Styles

The package serves its stylesheet from its own route and links it on every page that renders a component, so the copy
1.x published is no longer read:

1. Delete `public/vendor/form-components`, or the folder your `publish_path` pointed at.
2. Remove `@componentStyles` from your layout. It still works, but injection makes it unnecessary unless you turn
   `inject_styles` off.

The `form-styles` and `form-resources` publish tags are gone. See [installation](installation.md#styles) for placing
the stylesheet yourself.

### Classes and attributes in the markup

The stylesheet is rebuilt on Tailwind CSS 4, and the markup no longer carries what the old one styled. CSS or scripts
that select any of these no longer match anything:

- The `fc-form`, `form-group__*`, `form-group--*`, `form-btn`, `btn-*`, `tg-*` and `fc-is-invalid` classes.
- The `label-type`, `border`, `border-radius`, `position`, `with-icon`, `with-visibility`, `with-clearing`,
  `invalidated-title`, `interactive` and `autoexpand` attributes 1.x rendered on fields and labels.

The component attributes of the same names, such as `<x-form::input label-type="floating" />`, keep working. Style
fields with [CSS variables](theming.md) and your own classes through `class` and `label`, or
[publish](publishing.md) a component to change its markup.

### Look

Fields keep their layouts, borders and corners, with a few changes:

| 1.x                                         | 2.0                             | To keep the old look      |
|---------------------------------------------|---------------------------------|---------------------------|
| Green switches, blue checkboxes and radios  | The brand colour, black         | Set `--fc-primary`        |
| Fields with a fill                          | Fields showing the page behind  | Set `--fc-field`          |
| The browser's form font                     | The font of the page            | Set `--fc-font`           |
| A glow around focused fields                | No glow                         | Add a `:focus` style      |

Components also turn dark inside an element with the `dark` class or a dark `color-scheme`, so an app that already
uses either gets dark fields. See [theming](theming.md#dark-mode).

## Scripts

The global script that wired up behaviour on page load is gone. Each field now ships its own Alpine data, which your
app registers.

1. Remove `@componentScripts` from your layout. Blade no longer knows it and would print it as text.
2. Register the fields' Alpine data and rebuild your scripts:

```bash
php artisan form-components:install
```

```bash
npm install && npm run build
```

Fields without their Alpine data still render and submit, but revealing a password, clearing a search, growing a
textarea, naming chosen files and hiding errors as people type stop working. See
[installation](installation.md#install-command) for what the command changes, or for registering the scripts by hand.

The `form-scripts` publish tag and the `form-components.js` script are gone. Scripts that hooked into the old one, or
into the classes it toggled, need to move to Alpine or to plain events on the fields.

## Classes and views

Component classes and views are renamed. This matters if your config, your own classes or your views refer to them:

| 1.x                                                   | 2.0                                                               |
|-------------------------------------------------------|-------------------------------------------------------------------|
| `Bjnstnkvc\FormComponents\View\Components\Form\Input` | `Bjnstnkvc\FormComponents\Components\Input\View\Components\Input` |
| `form-components::form.input`                         | `form-components::input`                                          |

Every component follows the same pattern, e.g. `DateTime` becomes
`Bjnstnkvc\FormComponents\Components\DateTime\View\Components\DateTime` and `form-components::date-time`.

Classes extending a component lose these public members:

- `renderIcon()` on every field with an icon.
- `renderVisibilityIcon()` on Password and `renderSearchIcon()` on Search.
- The `value` property on Checkbox. On Radio, `value` now holds the value the radio submits.

## Components

### Every field

- A field without a `title` takes it from its name in headline case, e.g. `First Name` for `first_name` instead of
  `First_name`. Pass a `title` to keep the old one.
- Titles are escaped, so markup in a title shows as text. Pass an `HtmlString` to keep it.

- Switches bound to `false`, such as `:interactive="false"`, `:show-icon="false"` or `:switch="false"`, turn the
  option off instead of falling back to the config.
- Image icons have an empty `alt` instead of one like `Email icon`.

### Base

- `GET` forms leave out the CSRF token.

### Textarea

- The `autoexpand` attribute is renamed to `auto-expand`:

```blade
<x-form::textarea
    name="bio"
    auto-expand="true"
/>
```

### Select

- `values` given as an array or collection submit their keys as written instead of as slugs, so
  `['GB' => 'United Kingdom']` submits `GB` instead of `gb`. Check validation rules that expected the slugs.
- `default` chooses the option whose text matches it exactly instead of treating it as a wildcard pattern.
- A `multiple` select submits every chosen option under `name[]`.
- The `<select>` no longer carries a `value` attribute.

### Checkbox

- A checkbox given `checked` stays unchecked after a failed submission when people unchecked it.

### Radio

- Give each radio of a group its own `value`. 1.x radios had none, so every option of a group submitted `on`.
- A radio's id is its name and value, e.g. `plan_pro`, instead of its name, and its title comes from its value.
  Update CSS, scripts and browser tests that select radios by id.
- After a failed submission, only the radio whose value was submitted is chosen again.

### File

- `class` and `placeholder` go on the text showing the chosen files. Every other attribute goes on the file input only.
- A `multiple` file field submits every chosen file under `name[]`.
- `value` shows as text until a file is chosen instead of going on the file input.

### Date-Time

- `value` is written as a local date and time such as `2026-02-15T18:30:00`, the way the browser submits it, instead
  of with a space before the time.

### Button

- A button without a `name` or `id` renders no `id`.

## Everything else

The [changelog](../CHANGELOG.md) lists every change in 2.0, including the new features: Livewire binding, dark mode,
translations and support for assistive technology.
