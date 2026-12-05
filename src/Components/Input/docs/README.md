# Input

The Input component renders a text field: an `<input>` with its title, an optional icon and its validation messages,
wrapped in a `<label>`. The Email, Password, Search, Textarea, Select, Date, Time, Date & Time and File components are
built the same way, so what this page says about titles, borders, errors and icons holds for them too.

| Light                                    | Dark                                   |
|------------------------------------------|----------------------------------------|
| ![Input fields, light](images/light.png) | ![Input fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::input name="full_name" />
```

This renders:

```html
<label
    for="full_name"
    x-data="form_input"
>
    <input
        type="text"
        placeholder="Full Name"
        id="full_name"
        name="full_name"
        value=""
        aria-labelledby="full_name-title"
        x-ref="input"
    >

    <span id="full_name-title">
        Full Name
    </span>
</label>
```

## Attributes

| Attribute           | Default                    | Description                                                               |
|---------------------|----------------------------|---------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the value is submitted under, written as a slug such as `full_name`. |
| `id`                | The name                   | Id of the input. Its title and error take their ids from it.              |
| `title`             | Name in headline case      | Title naming the field, also used as its placeholder.                     |
| `value`             | None                       | Value the input starts with.                                              |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                        |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                      |
| `border`            | `border` config            | Border of the input: `bottom` or `full`.                                  |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.            |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.      |
| `interactive`       | `interactive` config       | Whether the error hides while the input holds a value.                    |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                                |
| `icon`              | `icons.input` config       | Icon shown at the end of the input, as markup, an image or an SVG file.   |

Every other attribute, such as `type`, `placeholder`, `autocomplete`, `required`, `class` or `wire:model`, goes on the
`<input>` as given. A `type` or `placeholder` you pass replaces the input's own, so `type="tel"` renders a phone field.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

After a failed submission, the input shows what was submitted instead of its `value`, so people don't type it again.
Values and titles are escaped, so text from the request can't add markup to the page. Pass an `HtmlString` as the
`title` to keep markup in it, and the placeholder shows its text alone.

## Label types

| Label type | Title                                                                                            |
|------------|--------------------------------------------------------------------------------------------------|
| `column`   | Sits above the input.                                                                            |
| `row`      | Sits beside the input, with the error below the input.                                           |
| `floating` | Shows as the placeholder, then rises above the value once the input is focused or holds a value. |

A floating title on a full border opens a notch in the border to sit in, instead of the border running through it.

## Borders

A `bottom` border underlines the value, so the value lines up with the title. A `full` border draws a box around the
value with room on both sides, with corners set by `border-radius`. Bottom borders stay square.

## Errors

The field shows the validation messages of its `name` below the input, using the [Error component](../../Error/docs/README.md).
While the field is invalid, the `<label>` carries the `invalid` attribute and the border takes the error colour. With
`invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error while the input holds a value
and shows it again once the value is removed, so people see the error go away as they fix it. This needs the field's
Alpine data, `form_input`, which `php artisan form-components:install` registers. Without it, the field still renders
and submits, and its error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::input wire:model="profile.firstName" />
```

The field takes its name from the property as written, here `profile.firstName`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `profile_firstName`, and its title is the last part of the property in headline case, `First Name`.
Modifiers such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a
field with neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The icon sits at the end of the input, which keeps its value clear of it. The Input component has none by default. Give
it one with `icon`, or every Input one with `icons.input` in the config:

```blade
<x-form::input
    name="username"
    icon="/images/user.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`.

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

A floating title shows as the placeholder until it rises, so the field is never left without a visible name. Pass an
`autocomplete` value such as `name` or `email` so browsers and password managers can fill the field in.
