# Laravel Form Components

Blade form components for Laravel that render a field's title, value, icon and validation messages from a single tag.
They bring their own stylesheet, theme through CSS variables, turn dark with your app, and bind to Livewire properties.

<picture>
    <source
        media="(prefers-color-scheme: dark)"
        srcset="docs/images/dark.png"
    >
    <img
        src="docs/images/light.png"
        alt="Every component with its title above, beside and inside the field"
    >
</picture>

## Requirements

- PHP 8.3 or later
- Laravel 12 or 13
- [Alpine.js](https://alpinejs.dev), which the install command adds if your app has none

## Quick start

Install the package:

```bash
composer require bjnstnkvc/form-components
```

Register the components' scripts and rebuild your assets:

```bash
php artisan form-components:install
```

```bash
npm install && npm run build
```

Write a form:

```blade
<x-form::base
    action="{{ route('profile.update') }}"
    method="PUT"
>
    <x-form::input name="full_name" />

    <x-form::email name="email" />

    <x-form::password name="password" />

    <x-form::button name="save" />
</x-form::base>
```

Each field shows its title, the old input after a failed submission and its validation messages. The stylesheet links
itself on every page that renders a component, so there is no tag to add. In a Livewire component, bind a field with
`wire:model="email"` and leave out its name.

## Components

| Component                                               | Renders                                                     |
|---------------------------------------------------------|-------------------------------------------------------------|
| [Base](src/Components/Base/docs/README.md)              | A form with its CSRF token and method field.                |
| [Input](src/Components/Input/docs/README.md)            | A text field, and the options every field shares.           |
| [Email](src/Components/Email/docs/README.md)            | An email field.                                             |
| [Password](src/Components/Password/docs/README.md)      | A password field with a button that shows the password.     |
| [Search](src/Components/Search/docs/README.md)          | A search field with a button that clears it.                |
| [Textarea](src/Components/Textarea/docs/README.md)      | A text area that can grow to fit its text.                  |
| [Select](src/Components/Select/docs/README.md)          | A select with options from text, an array or models.        |
| [Date](src/Components/Date/docs/README.md)              | A date field.                                               |
| [Time](src/Components/Time/docs/README.md)              | A time field.                                               |
| [Date-Time](src/Components/DateTime/docs/README.md)     | A local date and time field.                                |
| [File](src/Components/File/docs/README.md)              | A file field that names the chosen files.                   |
| [Checkbox](src/Components/Checkbox/docs/README.md)      | A switch or a plain checkbox.                               |
| [Radio](src/Components/Radio/docs/README.md)            | A switch or a plain radio, grouped by name.                 |
| [Button](src/Components/Button/docs/README.md)          | A submit button, or a link drawn as one.                    |
| [Error](src/Components/Error/docs/README.md)            | A field's validation messages anywhere on the page.         |

## Guides

- [Installation](docs/installation.md): what the install command does, and setting up styles and scripts by hand.
- [Configuration](docs/configuration.md): the config file, its defaults and the translations.
- [Theming](docs/theming.md): colours, fonts, corners and dark mode.
- [Publishing components](docs/publishing.md): copying a component into your app to change it freely.
- [Upgrading to 2.0](docs/upgrading.md): every breaking change since 1.x and what to do about it.

## Changelog

See the [changelog](CHANGELOG.md) for what changed in each release.

## Contributing

See [contributing](CONTRIBUTING.md) to run the package locally and open a pull request.

## License

The MIT License (MIT). See the [license file](LICENSE) for more information.
