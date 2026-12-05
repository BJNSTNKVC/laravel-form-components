@verbatim
## Form Components

`bjnstnkvc/form-components` provides Blade form components. One tag renders a field's `<label>`, title, control, icon,
old input and validation messages, and the package links its own stylesheet on every page that renders a component.

### Components

- `<x-form::base>` wraps a form and adds its CSRF token and `_method` field.
- `<x-form::input>`, `<x-form::email>`, `<x-form::password>`, `<x-form::search>` and `<x-form::textarea>` take text.
- `<x-form::select>` takes options from `values` as text (`"it: Italy, es: Spain"`) or an array, or from `:model`.
- `<x-form::date>`, `<x-form::time>` and `<x-form::date-time>` take dates, as text or Carbon instances.
- `<x-form::file>` uploads files, and `<x-form::checkbox>` and `<x-form::radio>` are drawn as switches by default.
- `<x-form::button>` submits the form, or renders a link drawn as a button when given a `link`.
- `<x-form::error>` shows a field's validation messages somewhere other than below the field.

The tag prefix and separator come from the `prefix` and `separator` values in `config/form_components.php`, so follow
them when an app has changed them, e.g. `<x-form-input>`.

### Rules

- Use these components for form fields instead of writing `<input>`, `<label>` or `<form>` markup by hand.
- Give every field a `name` written as a slug, e.g. `first_name`. Its id, title (`First Name`), placeholder, old input
  and error messages all follow from it, so only pass `title` when the headline case of the name reads wrong.
- Fields already show old input and their errors. Do not add `old()`, `@error` or `$errors` markup around them.
- `<x-form::base>` already adds `@csrf` and `@method`. Do not add them yourself. Add `enctype="multipart/form-data"`
  when it holds a File field.
- Attributes a component does not define, such as `type`, `required`, `autocomplete`, `class` or `wire:model`, go on
  its control as given. `label` adds classes to the `<label>` wrapping the field.
- Options such as `interactive`, `show-icon` or `switch` take `"true"` or `"false"`, or a bound value such as
  `:switch="false"`. Leave them out to use the config default.
- In Livewire, bind a field with `wire:model` and leave out `name`. The field takes its name from the property, so it
  shows the errors of nested properties and form objects too. A field with neither `name` nor `wire:model` throws.
- Theme components with CSS variables such as `--fc-primary`, `--fc-field-foreground`, `--fc-danger` and
  `--fc-radius-small`, never by overriding the package's `fc:` classes. Components turn dark inside a `dark` class.
- Do not link the stylesheet or add `@componentStyles` unless `inject_styles` is `false` in the config.
- Behaviour such as showing a password, clearing a search, growing a textarea or hiding `interactive` errors runs on
  Alpine data the app registers. When it is missing, run `php artisan form-components:install` and rebuild the assets
  instead of writing Alpine code for it.

### Example

```blade
<x-form::base
    action="{{ route('profile.update') }}"
    method="PUT"
>
    <x-form::input
        name="full_name"
        autocomplete="name"
        required
    />

    <x-form::email
        name="email"
        autocomplete="email"
    />

    <x-form::select
        name="country"
        values="it: Italy, es: Spain"
        placeholder="Choose a country"
    />

    <x-form::checkbox
        name="newsletter"
        :checked="$user->subscribed"
    />

    <x-form::button name="save" />
</x-form::base>
```

For every attribute of each component, use the `form-components-development` skill.
@endverbatim
