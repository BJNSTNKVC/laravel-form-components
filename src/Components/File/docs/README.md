# File

The File component renders a file field: an `<input type="file">` with its title, an upload icon, the name of the
chosen file and its validation messages, wrapped in a `<label>`. It is built like the
[Input component](../../Input/docs/README.md), so its titles, label types, borders, errors and icons work the same way.

| Light                                   | Dark                                  |
|-----------------------------------------|---------------------------------------|
| ![File fields, light](images/light.png) | ![File fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::file name="photo" />
```

This renders:

```html
<label
    for="photo"
    x-data="form_file"
    data-chosen=":count files"
>
    <input
        type="file"
        id="photo"
        name="photo"
        aria-labelledby="photo-title"
        x-ref="input"
    >

    <input
        placeholder="Photo"
        type="text"
        value=""
        tabindex="-1"
        aria-hidden="true"
        x-ref="holder"
    >

    <span id="photo-title">
        Photo
    </span>

    <span aria-hidden="true">
        <svg>...</svg>
    </span>
</label>
```

The file input covers the whole field without showing, so a click anywhere on it, or a file dropped onto it, reaches
the browser's own file picker. The text input below it shows what was chosen.

## Attributes

| Attribute           | Default                    | Description                                                              |
|---------------------|----------------------------|--------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the files are submitted under, written as a slug such as `photo`.   |
| `id`                | The name                   | Id of the file input. Its title and error take their ids from it.        |
| `title`             | Name in headline case      | Title naming the field, also used as its placeholder.                    |
| `value`             | None                       | Name of a file shown until another is chosen, such as one uploaded.      |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                       |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                     |
| `border`            | `border` config            | Border of the field: `bottom` or `full`.                                 |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.           |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.     |
| `interactive`       | `interactive` config       | Whether the error hides once a file is chosen.                           |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                               |
| `icon`              | `icons.file` config        | Icon shown at the end of the field, as markup, an image or an SVG file.  |

Every other attribute, such as `accept`, `multiple`, `capture`, `required` or `wire:model`, goes on the file input as
given. `class` and `placeholder` go on the text showing the chosen files instead, since that is what people see, so
`placeholder="Choose a picture"` replaces the title as the placeholder.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Choosing files

Once a file is chosen, the field shows its name. With several chosen, it shows how many, e.g. `3 files`, from the
`chosen` line of the `form-components::file` translations. This needs the field's Alpine data, `form_file`, which
`php artisan form-components:install` registers. Without it, the field still renders and submits, and keeps showing
its placeholder.

With `multiple`, people can choose several files, which the field submits as an array, with `[]` added to its name:

```blade
<x-form::file
    name="photos"
    accept="image/*"
    multiple
/>
```

Validate the files under `photos` and each of them under `photos.*`. The field shows the errors of `photos`.

## Values

Browsers never let a page fill in a file input, so a failed submission can't bring back the chosen file, and the field
ignores old input. `value` shows the name of a file people already have instead, such as the one they uploaded before,
until they choose another. Removing the choice brings it back. `value` is only shown, never submitted. Values and titles
are escaped, so text from the request can't add markup to the page. Pass an `HtmlString` as the `title` to keep markup
in it, and the placeholder shows its text alone.

```blade
<x-form::file
    name="cv"
    value="cv.pdf"
/>
```

## Label types and borders

The title sits above the field (`column`), beside it (`row`) or inside it until a file is chosen (`floating`). A
floating title rises once the field shows a file name, from a choice or from `value`. The border underlines the field
(`bottom`) or draws a box around it (`full`), with corners set by `border-radius`. See
[Label types](../../Input/docs/README.md#label-types) and [Borders](../../Input/docs/README.md#borders) in the Input
docs for how each one looks.

## Errors

The field shows the validation messages of its `name` below it, using the [Error component](../../Error/docs/README.md).
While the field is invalid, the `<label>` carries the `invalid` attribute and the border takes the error colour. With
`invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error once a file is chosen and
shows it again if the choice is removed, so people see the error go away as they fix it. This also needs `form_file`.
Without it, the error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::file wire:model="profile.photo" />
```

The field takes its name from the property as written, here `profile.photo`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `profile_photo`, and its title is the last part of the property in headline case, `Photo`. Modifiers
such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a field with
neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value. Livewire uploads the chosen
files once your component uses its `WithFileUploads` trait.

## Icons

The field shows an upload icon at the end, taken from `icons.file` in the config. Give one field another icon with
`icon`, or every File field one by changing `icons.file`:

```blade
<x-form::file
    name="photo"
    icon="/images/camera.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`, or empty `icons.file` in the config to leave it out of every File field. Long file names are cut
short with an ellipsis before they reach the icon.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. The icon takes the same colour. Errors take `--fc-danger`, the keyboard focus outline
takes `--fc-primary`, and the corners of full borders take `--fc-radius-small` and `--fc-radius-pill`. See
[Theming](../../../../docs/theming.md) for every variable. Add your own classes to the text showing the chosen files
with `class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The file input is the control people reach with the keyboard and assistive technology. It is named after its title
with `aria-labelledby`, and the field draws an outline while it has keyboard focus, since the input itself doesn't
show. An invalid file input is marked with `aria-invalid` and described by its error with `aria-describedby`, staying
in step as an interactive error hides and returns.

The text showing the chosen files is left out of the tab order and hidden from screen readers, which announce the
chosen file from the file input instead. The notch and the icon are hidden too, and image icons have an empty `alt`,
so only the title, the file input and the error are read.
