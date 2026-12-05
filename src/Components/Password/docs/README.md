# Password

The Password component renders a password field: an `<input type="password">` with its title, a lock icon, a button
that shows and hides the typed password, and its validation messages, wrapped in a `<label>`. It is built like the
[Input component](../../Input/docs/README.md), so its titles, label types, borders, errors and icons work the same way.

| Light                                       | Dark                                      |
|---------------------------------------------|-------------------------------------------|
| ![Password fields, light](images/light.png) | ![Password fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::password name="password" />
```

This renders:

```html
<label
    for="password"
    x-data="form_password"
>
    <input
        type="password"
        placeholder="Password"
        id="password"
        name="password"
        value=""
        aria-labelledby="password-title"
        x-ref="input"
    >

    <span id="password-title">
        Password
    </span>

    <span>
        <button
            type="button"
            aria-label="Show password"
            aria-controls="password"
            x-ref="show"
        >
            <svg>...</svg>
        </button>
        <button
            type="button"
            aria-label="Hide password"
            aria-controls="password"
            x-ref="hide"
            hidden
        >
            <svg>...</svg>
        </button>
        <span aria-hidden="true">
            <svg>...</svg>
        </span>
    </span>
</label>
```

## Attributes

| Attribute             | Default                      | Description                                                                  |
|-----------------------|------------------------------|------------------------------------------------------------------------------|
| `name`                | The `wire:model`             | Name the value is submitted under, written as a slug such as `new_password`. |
| `id`                  | The name                     | Id of the input. Its title and error take their ids from it.                 |
| `title`               | Name in headline case        | Title naming the field, also used as its placeholder.                        |
| `value`               | None                         | Password the input starts with.                                              |
| `label`               | None                         | Classes added to the `<label>` wrapping the field.                           |
| `label-type`          | `label_type` config          | Where the title sits: `column`, `row` or `floating`.                         |
| `border`              | `border` config              | Border of the input: `bottom` or `full`.                                     |
| `border-radius`       | `radius` config              | Corners of a full border: `squared`, `rounded-s` or `rounded`.               |
| `invalidated-title`   | `invalidated_title` config   | Whether the title takes the error colour while the field is invalid.         |
| `interactive`         | `interactive` config         | Whether the error hides while the input holds a value.                       |
| `show-icon`           | `icon` config                | Whether the icon is shown.                                                   |
| `icon`                | `icons.password.icon` config | Icon shown at the end of the input, as markup, an image or an SVG file.      |
| `password-visibility` | `password_visibility` config | Whether the button showing and hiding the password is shown.                 |

Every other attribute, such as `autocomplete`, `minlength`, `required`, `class` or `wire:model`, goes on the `<input>`
as given. A `placeholder` you pass replaces the title as the placeholder, e.g. `placeholder="At least 8 characters"`.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

The input is a `password` input, so browsers hide what is typed and offer to save or fill in passwords. A `value` or old
input fills the field, but Laravel leaves `password`, `password_confirmation` and `current_password` out of old input by
default, so fields with those names come back empty after a failed submission. Values and titles are escaped, so text
from the request can't add markup to the page. Pass an `HtmlString` as the `title` to keep markup in it, and the
placeholder shows its text alone.

## Showing the password

The field shows an eye button at the end of the input. A click, or Enter or Space once it has focus, turns the input
into a text input so the password can be read, and swaps the button for a crossed-out eye that hides it again. Focus
moves to the new button each time, so keyboard users stay on the toggle. The input keeps its value either way.

Leave the button out of one field with `password-visibility="false"`, or out of every Password field by setting
`password_visibility` to `false` in the config. Change its icons with `icons.password.show` and `icons.password.hide`,
which take markup, an image or an SVG file like `icon`.

The button needs the field's Alpine data, `form_password`, which `php artisan form-components:install` registers.
Without it, the field still renders and submits, and the button does nothing.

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
and shows it again once the value is removed, so people see the error go away as they fix it. This also needs
`form_password`. Without it, the error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::password wire:model="account.newPassword" />
```

The field takes its name from the property as written, here `account.newPassword`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `account_newPassword`, and its title is the last part of the property in headline case, `New Password`.
Modifiers such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a
field with neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The field shows a lock at the end of the input, after the eye button, taken from `icons.password.icon` in the config.
Give one field another icon with `icon`, or every Password field one by changing `icons.password.icon`:

```blade
<x-form::password
    name="password"
    icon="/images/key.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`, or empty `icons.password.icon` in the config to leave it out of every Password field. The input
keeps room for whichever of the icon and the button it shows.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. The icon and the button take the same colour. Errors take `--fc-danger`, and the
corners of full borders take `--fc-radius-small` and `--fc-radius-pill`. See [Theming](../../../../docs/theming.md)
for every variable. Add your own classes to the input with `class` and to the `<label>` with `label`. Consecutive
fields space themselves.

## Accessibility

The input is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. An invalid input is marked with `aria-invalid` and described by its error with `aria-describedby`, staying in
step as an interactive error hides and returns. The notch and the lock icon are hidden from screen readers, and image
icons have an empty `alt`, so only the title, the button and the error are read.

The show and hide buttons are real `<button>` elements named "Show password" and "Hide password", which come from the
`form-components::password` translations, and point at the input with `aria-controls`. Only one of them shows at a
time. Pass `autocomplete="current-password"` on sign-in forms and `autocomplete="new-password"` where people choose a
password, so browsers and password managers fill in or suggest the right one.
