# Textarea

The Textarea component renders a field for longer text: a `<textarea>` with its title, an optional icon and its
validation messages, wrapped in a `<label>`. It can grow to fit what is typed. It is built like the
[Input component](../../Input/docs/README.md), so its titles, label types, borders, errors and icons work the same way.

| Light                                       | Dark                                      |
|---------------------------------------------|-------------------------------------------|
| ![Textarea fields, light](images/light.png) | ![Textarea fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::textarea name="bio" />
```

This renders:

```html
<label
    for="bio"
    x-data="form_textarea"
>
    <textarea
        placeholder="Bio"
        rows="2"
        id="bio"
        name="bio"
        aria-labelledby="bio-title"
        x-ref="textarea"
    ></textarea>

    <span id="bio-title">
        Bio
    </span>
</label>
```

## Attributes

| Attribute           | Default                    | Description                                                                |
|---------------------|----------------------------|----------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the text is submitted under, written as a slug such as `bio`.         |
| `id`                | The name                   | Id of the textarea. Its title and error take their ids from it.            |
| `title`             | Name in headline case      | Title naming the field, also used as its placeholder.                      |
| `value`             | None                       | Text the textarea starts with.                                             |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                         |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                       |
| `border`            | `border` config            | Border of the textarea: `bottom` or `full`.                                |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.             |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.       |
| `interactive`       | `interactive` config       | Whether the error hides while the textarea holds text.                     |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                                 |
| `icon`              | `icons.textarea` config    | Icon shown at the end of the textarea, as markup, an image or an SVG file. |
| `auto-expand`       | `auto_expand` config       | Whether the textarea grows to fit its text.                                |

Every other attribute, such as `maxlength`, `required`, `class` or `wire:model`, goes on the `<textarea>` as given. A
`placeholder` or `rows` you pass replaces the textarea's own, so `rows="6"` renders a taller field.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

The `value` goes between the `<textarea>` tags, line breaks included. After a failed submission, the textarea shows what
was submitted instead of its `value`, so people don't type it again. Values and titles are escaped, so text from the
request can't add markup to the page or close the textarea early. Pass an `HtmlString` as the `title` to keep markup in
it, and the placeholder shows its text alone.

## Growing with its text

The textarea starts two rows high and keeps that height, so longer text scrolls inside it. People can't drag it to
another size, which would break the layout around it.

With `auto-expand` on, it grows as text is typed so all of it stays in view, and shrinks again as text is removed,
never below its rows. It also fits the text it starts with, such as old input, as soon as the page loads:

```blade
<x-form::textarea
    name="bio"
    auto-expand="true"
/>
```

Turn it on for every Textarea by setting `auto_expand` to `true` in the config. Growing needs the field's Alpine data,
`form_textarea`, which `php artisan form-components:install` registers. Without it, the field still renders and
submits, and keeps its height.

## Label types and borders

The title sits above the textarea (`column`), beside it (`row`) or inside it until the textarea is focused or holds
text (`floating`). The border underlines the text (`bottom`) or draws a box around it (`full`), with corners set by
`border-radius`. See [Label types](../../Input/docs/README.md#label-types) and
[Borders](../../Input/docs/README.md#borders) in the Input docs for how each one looks.

## Errors

The field shows the validation messages of its `name` below the textarea, using the
[Error component](../../Error/docs/README.md). While the field is invalid, the `<label>` carries the `invalid` attribute
and the border takes the error colour. With `invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error while the textarea holds text
and shows it again once the text is removed, so people see the error go away as they fix it. This also needs
`form_textarea`. Without it, the error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::textarea wire:model="profile.bio" />
```

The field takes its name from the property as written, here `profile.bio`, so it shows the validation messages Livewire
keeps for that property, nested properties and form objects included. Its id is the property with dots swapped for
underscores, `profile_bio`, and its title is the last part of the property in headline case, `Bio`. Modifiers such as
`wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a field with neither a
`name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The icon sits in the top corner at the end of the textarea, which keeps its text clear of it. The Textarea component
has none by default. Give it one with `icon`, or every Textarea one with `icons.textarea` in the config:

```blade
<x-form::textarea
    name="bio"
    icon="/images/note.png"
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
textarea with `class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The textarea is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. An invalid textarea is marked with `aria-invalid` and described by its error with `aria-describedby`,
staying in step as an interactive error hides and returns. The notch and the icon are hidden from screen readers, and
image icons have an empty `alt`, so only the title and the error are read.

A floating title shows as the placeholder until it rises, so the field is never left without a visible name. Growing
with its text means people who zoom in or use a screen magnifier don't have to scroll inside the field to read what
they wrote.
