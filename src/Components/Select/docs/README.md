# Select

The Select component renders a dropdown: a `<select>` with its options, its title, an arrow icon and its validation
messages, wrapped in a `<label>`. It takes its options as text, an array or a list of models. It is built like the
[Input component](../../Input/docs/README.md), so its titles, label types, borders, errors and icons work the same way.

| Light                                     | Dark                                    |
|-------------------------------------------|-----------------------------------------|
| ![Select fields, light](images/light.png) | ![Select fields, dark](images/dark.png) |

## Usage

Name the field and list its options:

```blade
<x-form::select
    name="country"
    values="Italy, Spain"
/>
```

This renders:

```html
<label
    for="country"
    x-data="form_select"
>
    <select
        id="country"
        name="country"
        aria-labelledby="country-title"
        x-ref="select"
    >
        <option value="italy">
            Italy
        </option>
        <option value="spain">
            Spain
        </option>
    </select>

    <span id="country-title">
        Country
    </span>

    <span aria-hidden="true">
        <svg>...</svg>
    </span>
</label>
```

## Attributes

| Attribute           | Default                    | Description                                                                   |
|---------------------|----------------------------|-------------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the choice is submitted under, written as a slug such as `country`.      |
| `id`                | The name                   | Id of the select. Its title and error take their ids from it.                 |
| `title`             | Name in headline case      | Title naming the field.                                                       |
| `values`            | None                       | Options as text such as `it: Italy, es: Spain`, or as an array.               |
| `model`             | None                       | Records to take the options from, such as a collection of models.             |
| `model-key`         | `id`                       | Attribute of each record submitted as its option's value.                     |
| `model-value`       | The model key              | Attribute of each record shown as its option's text.                          |
| `js-data-key`       | None                       | Name of a data attribute added to each record's option, such as `last-name`.  |
| `js-data-value`     | None                       | Attribute of each record the data attribute holds.                            |
| `placeholder`       | None                       | Text of an empty first option, chosen until people pick another.              |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                            |
| `label-type`        | `label_type` config        | Where the title sits: `column`, `row` or `floating`.                          |
| `border`            | `border` config            | Border of the select: `bottom` or `full`.                                     |
| `border-radius`     | `radius` config            | Corners of a full border: `squared`, `rounded-s` or `rounded`.                |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.          |
| `interactive`       | `interactive` config       | Whether the error hides while an option other than the placeholder is chosen. |
| `show-icon`         | `icon` config              | Whether the arrow icon is shown.                                              |
| `icon`              | `icons.select` config      | Arrow shown at the end of the select, as markup, an image or an SVG file.     |
| `default`           | None                       | Text of the option chosen when the page first loads.                          |

Every other attribute, such as `required`, `multiple`, `class` or `wire:model`, goes on the `<select>` as given.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Options

### From text

Separate options with commas. Each one is shown as written and submitted as a slug of it:

```blade
<x-form::select
    name="country"
    values="Italy, United Kingdom"
/>
```

```html
<option value="italy">Italy</option>
<option value="united-kingdom">United Kingdom</option>
```

Put a value and a colon before an option to submit that value instead. Only the first colon counts, so the text can
hold more:

```blade
<x-form::select
    name="country"
    values="it: Italy, gb: United Kingdom"
/>
```

```html
<option value="it">Italy</option>
<option value="gb">United Kingdom</option>
```

### From an array

Bind an array or a collection, and its keys become the values as given:

```blade
<x-form::select
    name="language"
    :values="['en_GB' => 'English', 'it_IT' => 'Italian']"
/>
```

```html
<option value="en_GB">English</option>
<option value="it_IT">Italian</option>
```

A list without keys submits each option's position, starting from `0`.

### From models

Bind records to `model`, such as the users from a controller, and name the attribute submitted with `model-key` and
the one shown with `model-value`:

```blade
<x-form::select
    name="user"
    :model="$users"
    model-key="id"
    model-value="first_name"
/>
```

```html
<option value="1">John</option>
<option value="2">Jane</option>
```

Records can be models, other objects or arrays. When `model` is given, `values` is left out.

To hand each option more of its record, for a script reading the chosen one, name a
[data attribute](https://developer.mozilla.org/en-US/docs/Web/API/HTMLElement/dataset) with `js-data-key` and the
record attribute it holds with `js-data-value`:

```blade
<x-form::select
    name="user"
    :model="$users"
    model-value="first_name"
    js-data-key="last-name"
    js-data-value="last_name"
/>
```

```html
<option value="1" data-last-name="Doe">John</option>
<option value="2" data-last-name="Does">Jane</option>
```

Option values, text and data are escaped, so text from the database can't add markup to the page.

## Choosing an option

A `placeholder` adds an empty option first, which is chosen until people pick another:

```blade
<x-form::select
    name="user"
    :model="$users"
    model-value="first_name"
    placeholder="Choose a user"
/>
```

```html
<option value="">Choose a user</option>
<option value="1">John</option>
<option value="2">Jane</option>
```

`default` chooses the option whose text it matches exactly, so `default="Jane"` above chooses Jane. After a failed
submission, the select chooses what was submitted instead of its `default`, so people don't pick it again. Without
either, the browser shows the placeholder, or the first option when there is none.

## Choosing several options

With `multiple`, the select lists its options in a taller box, without the arrow, and people can choose several. It
submits them as an array, with `[]` added to its name, and chooses every one of them again after a failed submission:

```blade
<x-form::select
    name="countries"
    values="it: Italy, es: Spain, pt: Portugal"
    multiple
/>
```

## Label types and borders

The title sits above the select (`column`), beside it (`row`) or inside it while the placeholder is chosen
(`floating`). A floating title rises as soon as an option is chosen, and stays risen on a select without a placeholder,
since it always shows an option. The border underlines the select (`bottom`) or draws a box around it (`full`), with
corners set by `border-radius`. See [Label types](../../Input/docs/README.md#label-types) and
[Borders](../../Input/docs/README.md#borders) in the Input docs for how each one looks.

## Errors

The field shows the validation messages of its `name` below the select, using the
[Error component](../../Error/docs/README.md). While the field is invalid, the `<label>` carries the `invalid` attribute
and the border takes the error colour. With `invalidated-title` on, the title takes it too.

Errors stay until the next submission. With `interactive` on, the field hides its error once an option is chosen and
shows it again if the placeholder is chosen, so people see the error go away as they fix it. This needs the field's
Alpine data, `form_select`, which `php artisan form-components:install` registers. Without it, the field still renders
and submits, and the error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::select
    wire:model="profile.country"
    values="Italy, Spain"
/>
```

The field takes its name from the property as written, here `profile.country`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `profile_country`, and its title is the last part of the property in headline case, `Country`.
Modifiers such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a
field with neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Icons

The arrow sits at the end of the select, which keeps the chosen option's text clear of it, and replaces the browser's
own arrow. Change it with `icon`, or for every Select with `icons.select` in the config:

```blade
<x-form::select
    name="country"
    values="Italy, Spain"
    icon="/images/chevron.png"
/>
```

`icon` takes markup such as an `<svg>`, which the field renders as given, or the path of an image. A path ending in
one of the `image_formats` from the config renders as an `<img>`. An SVG file whose format you removed from
`image_formats` is read and inlined instead, so it takes the colour of the field. Hide it with `show-icon="false"`,
and the browser's own arrow comes back.

## Styling

The field takes the font of the page and its text and border colour from `--fc-field-foreground`, with no fill of its
own unless you set `--fc-field`. Errors take `--fc-danger`, and the corners of full borders take `--fc-radius-small`
and `--fc-radius-pill`. See [Theming](../../../../README.md#theming) for every variable. Add your own classes to the
select with `class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The select is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
focus it. An invalid select is marked with `aria-invalid` and described by its error with `aria-describedby`, staying
in step as an interactive error hides and returns. The notch and the arrow are hidden from screen readers, and image
icons have an empty `alt`, so only the title, the options and the error are read.

The select stays a native `<select>`, so it opens, searches by typing and moves between options with the keyboard
the way the browser and the platform's assistive technology expect.
