---
name: form-components-development
description: Build forms with the bjnstnkvc/form-components Blade components, including fields, selects, checkboxes, radios, file uploads, buttons, validation errors, Livewire binding, config and theming.
---

# Form Components Development

## When to use this skill

Use this skill when writing or changing a form in a Blade view or a Livewire component of an app that requires
`bjnstnkvc/form-components`, or when changing how its components look or behave across the app.

## Setup

- `composer require bjnstnkvc/form-components` registers the components. They render straight away.
- `php artisan form-components:install` registers each field's Alpine data in the script that starts Alpine, and adds
  Alpine when the app has none. Run `npm install && npm run build` afterwards.
- The stylesheet links itself on pages that render a component. With `inject_styles` set to `false`, add
  `@componentStyles` to the layout instead.
- `php artisan vendor:publish --tag=form-config` publishes `config/form_components.php`, and `--tag=form-lang`
  publishes the translations to `lang/vendor/form-components`.

## Tags

Tags are `<x-{prefix}{separator}{name}>`, `<x-form::input>` with the default `prefix` of `form` and `separator` of
`::`. Read both from `config/form_components.php` when the app has published it. The `components` value lists the
registered components, keyed by name: `base`, `button`, `checkbox`, `date`, `date-time`, `email`, `error`, `file`,
`input`, `password`, `radio`, `search`, `select`, `textarea` and `time`.

## Base

Wraps the fields in a `<form>` with a CSRF token. `method` takes any HTTP method, and `PUT`, `PATCH` and `DELETE` are
sent as `POST` with a `_method` field. `GET` forms leave the token out. Every other attribute goes on the `<form>`.

```blade
<x-form::base
    action="{{ route('avatar.store') }}"
    enctype="multipart/form-data"
>
    <x-form::file name="avatar" />

    <x-form::button name="upload" />
</x-form::base>
```

## Fields

Input, Email, Password, Search, Textarea, Select, Date, Time, Date-Time and File share these attributes:

| Attribute           | Default                    | Description                                                          |
|---------------------|----------------------------|----------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the value is submitted under, written as a slug.                |
| `id`                | The name                   | Id of the control. Its title and error take their ids from it.       |
| `title`             | Name in headline case      | Title naming the field, also its placeholder where it has one.       |
| `value`             | None                       | Value the control starts with. Old input replaces it.                |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                   |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                 |
| `border`            | `border` config            | Border of the control: `bottom` or `full`.                           |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.       |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid. |
| `interactive`       | `interactive` config       | Whether the error hides while the field holds a value.               |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                           |
| `icon`              | `icons.<name>` config      | Icon as markup, an image path or an SVG file path.                   |

- Every other attribute, such as `type`, `placeholder`, `autocomplete`, `required`, `min`, `max`, `class` or
  `wire:model`, goes on the control as given. A `type` or `placeholder` passed replaces the field's own.
- Values and titles are escaped. Pass an `Illuminate\Support\HtmlString` as `title` to keep markup in it.
- Each field shows its own error below itself, with `aria-invalid` and `aria-describedby` set for it.
- Pass `autocomplete` values such as `name`, `email`, `current-password` or `new-password` where they apply.

### Input, Email, Password and Search

```blade
<x-form::input
    name="phone"
    type="tel"
    autocomplete="tel"
/>

<x-form::email
    name="email"
    placeholder="john.doe@example.com"
/>

<x-form::password
    name="password"
    autocomplete="new-password"
/>

<x-form::search
    name="query"
    wire:model.live="query"
/>
```

- Password has a button that shows the password. Turn it off with `password-visibility="false"` or the
  `password_visibility` config. Laravel leaves `password`, `password_confirmation` and `current_password` out of old
  input, so those come back empty.
- Search has a button that clears it and fires an `input` event. Turn it off with `search-clearing="false"` or the
  `search_clearing` config.

### Textarea

`auto-expand="true"` makes it grow with its text, falling back to the `auto_expand` config. It starts two rows high,
and `rows` changes that. `value` goes between the tags.

### Select

| Attribute       | Description                                                                         |
|-----------------|-------------------------------------------------------------------------------------|
| `values`        | Options as text, e.g. `"Italy, Spain"` or `"it: Italy, es: Spain"`, or as an array. |
| `model`         | Records to take the options from, such as a collection of models.                   |
| `model-key`     | Attribute of each record submitted as its value, `id` by default.                   |
| `model-value`   | Attribute of each record shown as its text, the model key by default.               |
| `js-data-key`   | Name of a data attribute added to each record's option, e.g. `last-name`.           |
| `js-data-value` | Attribute of each record the data attribute holds.                                  |
| `placeholder`   | Text of an empty first option.                                                      |
| `default`       | Text of the option chosen on first load. Old input replaces it.                     |

- Text options without a value submit a slug of their text, so `"United Kingdom"` submits `united-kingdom`.
- Array keys become the values as given. A list without keys submits each position from `0`.
- With `model`, `values` is ignored.
- With `multiple`, the select submits an array and adds `[]` to its name.

```blade
<x-form::select
    name="user_id"
    title="User"
    :model="$users"
    model-value="name"
    placeholder="Choose a user"
/>
```

### Date, Time and Date-Time

- `value` takes text Carbon can parse or a date object, such as a model attribute cast to a date. Unparseable text
  throws.
- Date submits `YYYY-MM-DD`, Time submits `HH:MM:SS`, and Date-Time submits `YYYY-MM-DDTHH:MM:SS` with no time zone.
- Time and Date-Time take `step="1"` by default, so they include seconds. Pass `step="60"` for minutes only.
- Date-Time shows a date object in its own time zone. Convert it first, e.g. `->timezone($user->timezone)`.

```blade
<x-form::date-time
    name="starts_at"
    :value="$event->starts_at"
    step="60"
/>
```

### File

- The form needs `enctype="multipart/form-data"`.
- `value` shows the name of a file already uploaded, e.g. `value="cv.pdf"`. It is never submitted, and old input is
  ignored.
- `accept`, `multiple` and `capture` go on the file input. `class` and `placeholder` go on the text showing the chosen
  files. With `multiple`, it submits an array, so validate `photos` and `photos.*`.
- In Livewire, the component needs the `WithFileUploads` trait.

## Checkbox and Radio

| Attribute           | Default                    | Description                                                          |
|---------------------|----------------------------|----------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the value is submitted under, written as a slug.                |
| `title`             | Name in headline case      | Title naming the field. Radios take it from their `value` first.     |
| `id`                | The name                   | Id of the input. Radios take `<name>_<value>`, e.g. `plan_pro`.      |
| `position`          | `position` config          | Where the field sits: `left` or `center`.                            |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                   |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid. |
| `interactive`       | `interactive` config       | Whether the error hides once the field is checked.                   |
| `switch`            | `switch` config            | Whether it is drawn as a switch instead of a plain box or circle.    |
| `checked`           | `false`                    | Whether it starts checked. Old input replaces it.                    |

- A checkbox without a `value` submits `on`.
- Give each radio of a group the same `name` and its own `value`.

```blade
<x-form::checkbox
    name="terms"
    title="Accept the terms"
    :switch="false"
    required
/>

<x-form::radio
    name="plan"
    value="basic"
    :checked="$user->plan === 'basic'"
/>

<x-form::radio
    name="plan"
    value="pro"
    :checked="$user->plan === 'pro'"
/>
```

## Button

| Attribute       | Default                | Description                                                              |
|-----------------|------------------------|--------------------------------------------------------------------------|
| `name`          | None                   | Name the id and title are taken from. It is not submitted.               |
| `id`            | Name in camel case     | Id of the button.                                                        |
| `title`         | Name in headline case  | Text the button shows when it has no content of its own.                 |
| `link`          | None                   | Address that renders an `<a>` drawn as a button instead.                 |
| `border-radius` | `button_radius` config | Corners of the button: `squared`, `rounded-s`, `rounded-m` or `rounded`. |

- It is a `submit` button unless given another `type`. Pass `type="button"` for one that runs a script, e.g. with
  `wire:click`.
- Content between the tags replaces the title, so a button with content needs no `name`.

```blade
<x-form::button
    title="Cancel"
    link="{{ route('profile.show') }}"
/>

<x-form::button name="save" />
```

## Error

`<x-form::error name="email" />` shows the messages of `email` and renders nothing when it has none. Fields already
render it below themselves, so only use it to show messages elsewhere on the page.

## Livewire

Bind a field with `wire:model` and leave out `name`. With `wire:model="profile.firstName"`, the field is named
`profile.firstName`, its id is `profile_firstName` and its title is `First Name`, and it shows the errors Livewire keeps
for that property. Modifiers such as `.live` change none of these. A `name` passed still wins.

```blade
<x-form::input wire:model="form.firstName" />

<x-form::select
    wire:model.live="form.country"
    values="it: Italy, es: Spain"
/>
```

## Config

`config/form_components.php` sets the defaults each attribute overrides: `label_type`, `border`, `radius`, `icon`,
`position`, `switch`, `button_radius`, `invalidated_title`, `password_visibility`, `search_clearing`, `auto_expand`,
`interactive`, `image_formats` and `icons`. Change a value there to change every field, and an attribute to change one.
Run `php artisan config:clear` after changing it when the config is cached.

## Theming

Set CSS variables in the app's stylesheet, on `:root` or on any element to theme the components inside it:

| Variable                  | Styles                                                  |
|---------------------------|---------------------------------------------------------|
| `--fc-primary`            | Button background, checked switches, checkboxes, radios |
| `--fc-primary-foreground` | Button text and the knob of a checked switch            |
| `--fc-field`              | Field background, transparent by default                |
| `--fc-field-foreground`   | Field text and border                                   |
| `--fc-danger`             | Validation errors and invalid fields                    |
| `--fc-muted`              | Disabled buttons and unchecked switches                 |
| `--fc-font`               | Font family, the surrounding font by default            |
| `--fc-radius-small`       | `rounded-s` corners                                     |
| `--fc-radius-medium`      | `rounded-m` button corners                              |
| `--fc-radius-pill`        | `rounded` corners                                       |

Components turn dark inside a `dark` class or a dark `color-scheme`. Use `light-dark()` to give a variable separate
values. Do not override the package's `fc:` classes.

## Changing a component

When attributes and variables are not enough, copy a component into the app with
`php artisan components:publish Password`. It copies the class to `app/View/Components/Form`, the view to
`resources/views/components/form` and the script to `resources/js/components/form`, and points the config at the copy.
`php artisan components:restore Password` switches back, and `--delete` removes the copies.

## Common mistakes

- Adding `@csrf`, `@method`, `old()` or `@error` around components that already handle them.
- Passing a `title` that only repeats the headline case of the `name`.
- Passing both `name` and `wire:model` with the same value, when `wire:model` alone is enough.
- Writing Alpine code for behaviour the fields bring, instead of running `php artisan form-components:install`.
- Forgetting `enctype="multipart/form-data"` on a form with a File field.
- Giving radios of one group no `value`, which leaves them all with the same id.
