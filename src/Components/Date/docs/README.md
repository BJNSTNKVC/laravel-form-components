# Date

The Date component renders a date field: an `<input type="date">` with its title, a calendar icon and its validation
messages, wrapped in a `<label>`. It is built like the [Input component](../../Input/docs/README.md), so its titles,
label types, borders, errors and icons work the same way.

| Light                                   | Dark                                  |
|-----------------------------------------|---------------------------------------|
| ![Date fields, light](images/light.png) | ![Date fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::date name="start_date" />
```

This renders:

```html
<label
    for="start_date"
    x-data="form_date"
>
    <input
        type="date"
        id="start_date"
        name="start_date"
        value=""
        aria-labelledby="start_date-title"
        x-ref="input"
    >

    <span id="start_date-title">
        Start Date
    </span>

    <span aria-hidden="true">
        <svg>...</svg>
    </span>
</label>
```

The browser draws the date itself, in the format of the visitor's locale, such as `mm/dd/yyyy`, and always submits it
as `YYYY-MM-DD`.

## Attributes

| Attribute           | Default                    | Description                                                               |
|---------------------|----------------------------|---------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the date is submitted under, written as a slug such as `start_date`. |
| `id`                | The name                   | Id of the input. Its title and error take their ids from it.              |
| `title`             | Name in headline case      | Title naming the field.                                                   |
| `value`             | None                       | Date the input starts with, as text or a date object such as a `Carbon`.  |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                        |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                      |
| `border`            | `border` config            | Border of the input: `bottom` or `full`.                                  |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.            |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.      |
| `interactive`       | `interactive` config       | Whether the error hides while the input holds a date.                     |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                                |
| `icon`              | `icons.date` config        | Icon shown at the end of the input, as markup, an image or an SVG file.   |

Every other attribute, such as `min`, `max`, `step`, `required`, `class` or `wire:model`, goes on the `<input>` as
given:

```blade
<x-form::date
    name="check_in"
    min="2026-01-01"
    max="2026-12-31"
    required
/>
```

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

`value` takes a date as text, such as `2026-02-15` or `15 February 2026`, or a date object, such as a model attribute
cast to a date. The field reads it with [Carbon](https://carbon.nesbot.com) and keeps only the day, so
`2026-02-15 18:30:00` starts the input on 15 February 2026. Text Carbon can't read as a date throws an exception.

```blade
<x-form::date
    name="birthday"
    :value="$user->birthday"
/>
```

After a failed submission, the input shows what was submitted instead of its `value`, so people don't enter it again.
Values and titles are escaped, so text from the request can't add markup to the page. Pass an `HtmlString` as the
`title` to keep markup in it.

## Label types and borders

The title sits above the input (`column`), beside it (`row`) or inside it until a date is entered (`floating`). Since
the browser fills an empty date input with its format, a floating title stays hidden until the input holds a whole
date, then rises above it. Use a `column` or `row` title where people need to see what to enter before they start.

The border underlines the date (`bottom`) or draws a box around it (`full`), with corners set by `border-radius`. See
[Label types](../../Input/docs/README.md#label-types) and [Borders](../../Input/docs/README.md#borders) in the Input
docs for how each one looks.

## Errors

The field shows the validation messages of its `name` below the input, using the [Error component](../../Error/docs/README.md).
While the field is invalid, the `<label>` carries the `invalid` attribute and the border takes the error colour. With
`invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error once the input holds a whole
date and shows it again once the date is removed, so people see the error go away as they fix it. A date entered only
in part counts as empty. This needs the field's Alpine data, `form_date`, which `php artisan form-components:install`
registers. Without it, the field still renders and submits, a floating title doesn't follow what people enter, and
its error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::date wire:model="event.startDate" />
```

The field takes its name from the property as written, here `event.startDate`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `event_startDate`, and its title is the last part of the property in headline case, `Start Date`.
Modifiers such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a
field with neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The field shows a calendar icon at the end, taken from `icons.date` in the config. The browser's own picker button is
hidden under it, so in Chromium browsers a click on the icon opens the date picker. Give one field another icon with
`icon`, or every Date field one by changing `icons.date`:

```blade
<x-form::date
    name="start_date"
    icon="/images/calendar.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`, or empty `icons.date` in the config to leave it out of every Date field.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. The icon takes the same colour. Errors take `--fc-danger`, and the corners of full
borders take `--fc-radius-small` and `--fc-radius-pill`. See [Theming](../../../../docs/theming.md) for every
variable. In dark mode the field asks the browser for its dark date picker. Add your own classes to the input with
`class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The input is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. Screen readers read the title even while a floating title is hidden. An invalid input is marked with
`aria-invalid` and described by its error with `aria-describedby`, staying in step as an interactive error hides and
returns. The notch and the icon are hidden from screen readers, and image icons have an empty `alt`, so only the
title, the date and the error are read.

People can type the date or pick it from the browser's date picker, which works with the keyboard. Pass an
`autocomplete` value such as `bday` for a birthday so browsers can fill the field in.
