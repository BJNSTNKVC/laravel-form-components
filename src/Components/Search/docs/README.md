# Search

The Search component renders a search field: an `<input type="search">` with its title, a magnifier icon, a button
that clears the search, and its validation messages, wrapped in a `<label>`. It is built like the
[Input component](../../Input/docs/README.md), so its titles, label types, borders, errors and icons work the same way.

| Light                                     | Dark                                    |
|-------------------------------------------|-----------------------------------------|
| ![Search fields, light](images/light.png) | ![Search fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::search name="search" />
```

This renders:

```html
<label
    for="search"
    x-data="form_search"
>
    <input
        type="search"
        placeholder="Search"
        id="search"
        name="search"
        value=""
        aria-labelledby="search-title"
        x-ref="input"
    >

    <span id="search-title">
        Search
    </span>

    <span>
        <button
            type="button"
            aria-label="Clear search"
            aria-controls="search"
            x-ref="clear"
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

| Attribute           | Default                    | Description                                                                  |
|---------------------|----------------------------|------------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the value is submitted under, written as a slug such as `search_query`. |
| `id`                | The name                   | Id of the input. Its title and error take their ids from it.                 |
| `title`             | Name in headline case      | Title naming the field, also used as its placeholder.                        |
| `value`             | None                       | Search the input starts with.                                                |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                           |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                         |
| `border`            | `border` config            | Border of the input: `bottom` or `full`.                                     |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.               |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.         |
| `interactive`       | `interactive` config       | Whether the error hides while the input holds a value.                       |
| `show-icon`         | `icon` config              | Whether the icon is shown.                                                   |
| `search-clearing`   | `search_clearing` config   | Whether the button clearing the search is shown.                             |
| `icon`              | `icons.search.icon` config | Icon shown at the end of the input, as markup, an image or an SVG file.      |

Every other attribute, such as `autocomplete`, `minlength`, `required`, `class` or `wire:model.live`, goes on the
`<input>` as given. A `placeholder` you pass replaces the title as the placeholder, e.g. `placeholder="Search posts"`.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Values

The input is a `search` input, so pressing Enter submits its form and mobile keyboards show a search key. A `value` or
old input fills the field, with old input preferred so a failed submission keeps what was searched for. Values and
titles are escaped, so text from the request can't add markup to the page. Pass an `HtmlString` as the `title` to keep
markup in it, and the placeholder shows its text alone.

## Clearing the search

The field shows a cross button at the end of the input while it holds text. A click, or Enter or Space once it has
focus, empties the input, fires an `input` event as deleting the text does, and moves focus back to the input. The
button hides again until something is typed. The browser's own clear button is hidden, so the field shows only one.

Because clearing fires `input`, `wire:model.live` and your own `input` listeners pick up the empty search, and an
interactive error comes back as it would after deleting the text.

Leave the button out of one field with `search-clearing="false"`, or out of every Search field by setting
`search_clearing` to `false` in the config. Change its icon with `icons.search.clear`, which takes markup, an image or
an SVG file like `icon`.

The button needs the field's Alpine data, `form_search`, which `php artisan form-components:install` registers.
Without it, the field still renders and submits, and the button stays hidden.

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
and shows it again once the value is removed or cleared, so people see the error go away as they fix it. This also
needs `form_search`. Without it, the error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::search wire:model="filters.query" />
```

The field takes its name from the property as written, here `filters.query`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `filters_query`, and its title is the last part of the property in headline case, `Query`. Modifiers
such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a field with
neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The field shows a magnifier at the end of the input, after the clear button, taken from `icons.search.icon` in the
config. Give one field another icon with `icon`, or every Search field one by changing `icons.search.icon`:

```blade
<x-form::search
    name="search"
    icon="/images/lens.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide the icon with
`show-icon="false"`, or empty `icons.search.icon` in the config to leave it out of every Search field. The input
keeps room for whichever of the icon and the button it shows.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. The icon and the button take the same colour. Errors take `--fc-danger`, and the
corners of full borders take `--fc-radius-small` and `--fc-radius-pill`. See [Theming](../../../../docs/theming.md)
for every variable. Add your own classes to the input with `class` and to the `<label>` with `label`. Consecutive
fields space themselves.

## Accessibility

The input is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. Its `search` type gives it the searchbox role. An invalid input is marked with `aria-invalid` and described
by its error with `aria-describedby`, staying in step as an interactive error hides and returns. The notch and the
magnifier icon are hidden from screen readers, and image icons have an empty `alt`, so only the title, the button and
the error are read.

The clear button is a real `<button>` element named "Clear search", which comes from the `form-components::search`
translations, and points at the input with `aria-controls`. It is left out of the tab order while hidden, and focus
returns to the input once it clears the search, so keyboard users can type the next search straight away.
