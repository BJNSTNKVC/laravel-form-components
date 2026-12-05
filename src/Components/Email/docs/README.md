# Email

The Email component renders an email address field: an `<input type="email">` with its title, an envelope icon and its
validation messages, wrapped in a `<label>`. It is built like the [Input component](../../Input/docs/README.md), so its
titles, label types, borders, errors and icons work the same way.

| Light                                    | Dark                                   |
|------------------------------------------|----------------------------------------|
| ![Email fields, light](images/light.png) | ![Email fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::email name="email" />
```

This renders:

```html
<label
    for="email"
    x-data="form_email"
>
    <input
        type="email"
        placeholder="Email"
        id="email"
        name="email"
        value=""
        aria-labelledby="email-title"
        x-ref="input"
    >

    <span id="email-title">
        Email
    </span>

    <span aria-hidden="true">
        <svg>...</svg>
    </span>
</label>
```

## Attributes

| Attribute           | Default                    | Description                                                                |
|---------------------|----------------------------|----------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the value is submitted under, written as a slug such as `work_email`. |
| `id`                | The name                   | Id of the input. Its title and error take their ids from it.               |
| `title`             | Name in headline case      | Title naming the field, also used as its placeholder.                      |
| `value`             | None                       | Address the input starts with.                                             |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                         |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                       |
| `border`            | `border` config            | Border of the input: `bottom` or `full`.                                   |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.             |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.       |
| `interactive`       | `interactive` config       | Whether the error hides while the input holds a value.                     |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                                 |
| `icon`              | `icons.email` config       | Icon shown at the end of the input, as markup, an image or an SVG file.    |

Every other attribute, such as `autocomplete`, `multiple`, `required`, `class` or `wire:model`, goes on the `<input>`
as given. A `placeholder` you pass replaces the title as the placeholder, e.g. `placeholder="freddie@example.com"`.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

The input is an `email` input, so browsers offer an email keyboard on phones and won't submit a value that isn't an
address. Validate it on the server as well, e.g. with the `email` rule, as the browser check is easy to skip.

After a failed submission, the input shows what was submitted instead of its `value`, so people don't type it again.
Values and titles are escaped, so text from the request can't add markup to the page. Pass an `HtmlString` as the
`title` to keep markup in it, and the placeholder shows its text alone.

## Label types and borders

The title sits above the input (`column`), beside it (`row`) or inside it until the input is focused or holds a value
(`floating`). The border underlines the value (`bottom`) or draws a box around it (`full`), with corners set by
`border-radius`. See [Label types](../../Input/docs/README.md#label-types) and
[Borders](../../Input/docs/README.md#borders) in the Input docs for how each one looks.

## Errors

The field shows the validation messages of its `name` below the input, using the [Error component](../../Error/docs/README.md).
While the field is invalid, the `<label>` carries the `invalid` attribute and the border takes the error colour. With
`invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error while the input holds a value
and shows it again once the value is removed, so people see the error go away as they fix it. This needs the field's
Alpine data, `form_email`, which `php artisan form-components:install` registers. Without it, the field still renders
and submits, and its error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::email wire:model="profile.email" />
```

The field takes its name from the property as written, here `profile.email`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `profile_email`, and its title is the last part of the property in headline case, `Email`. Modifiers
such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a field with
neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The field shows an envelope at the end of the input, taken from `icons.email` in the config. Give one field another
icon with `icon`, or every Email field one by changing `icons.email`:

```blade
<x-form::email
    name="email"
    icon="/images/at.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`, or remove `icons.email` from the config to leave it out of every Email field.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. Errors take `--fc-danger`, and the corners of full borders take `--fc-radius-small`
and `--fc-radius-pill`. See [Theming](../../../../docs/theming.md) for every variable. Add your own classes to the
input with `class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The input is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. An invalid input is marked with `aria-invalid` and described by its error with `aria-describedby`, staying in
step as an interactive error hides and returns. The notch and the icon are hidden from screen readers, and image icons
have an empty `alt`, so only the title and the error are read.

A floating title shows as the placeholder until it rises, so the field is never left without a visible name. Pass
`autocomplete="email"` so browsers and password managers can fill the field in.
