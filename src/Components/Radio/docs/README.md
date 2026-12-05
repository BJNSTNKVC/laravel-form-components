# Radio

The Radio component renders one option of a choice where people pick a single answer: an `<input type="radio">` with
its title and its validation messages, wrapped in a `<label>`. Radios sharing a `name` form a group, and choosing one
clears the others. It is drawn as a switch by default, or as a plain radio. Its titles and errors work like the
[Input component](../../Input/docs/README.md)'s, though it sits beside its title instead of taking label types and
borders.

| Light                                    | Dark                                   |
|------------------------------------------|----------------------------------------|
| ![Radio fields, light](images/light.png) | ![Radio fields, dark](images/dark.png) |

## Usage

Give each option of the group the same name and its own value:

```blade
<x-form::radio
    name="plan"
    value="basic"
/>

<x-form::radio
    name="plan"
    value="pro"
/>
```

Each option renders:

```html
<label
    for="plan_basic"
    x-data="form_radio"
>
    <input
        type="radio"
        id="plan_basic"
        name="plan"
        value="basic"
        aria-labelledby="plan_basic-title"
        x-ref="input"
    >

    <i aria-hidden="true"></i>

    <span id="plan_basic-title">
        Basic
    </span>
</label>
```

## Attributes

| Attribute           | Default                          | Description                                                           |
|---------------------|----------------------------------|-----------------------------------------------------------------------|
| `name`              | The `wire:model`                 | Name the group is submitted under, written as a slug such as `plan`.  |
| `value`             | None                             | Value the radio submits once chosen. Without one, it submits `on`.    |
| `title`             | Value, or name, in headline case | Title naming the option.                                              |
| `id`                | Name and value, as a slug        | Id of the radio, such as `plan_basic`. Its title and error follow it. |
| `position`          | `position` config                | Where the field sits: `left` or `center`.                             |
| `label`             | None                             | Classes added to the `<label>` wrapping the field.                    |
| `invalidated-title` | `invalidated_title` config       | Whether the title takes the error colour while the field is invalid.  |
| `interactive`       | `interactive` config             | Whether the error hides once an option of the group is chosen.        |
| `switch`            | `switch` config                  | Whether the radio is drawn as a switch instead of a plain radio.      |
| `checked`           | `false`                          | Whether the radio starts chosen.                                      |

Every other attribute, such as `required`, `disabled`, `class` or `wire:model`, goes on the `<input>` as given. Without
a `value`, the id is the name alone, so give each radio of a group a `value` or an `id`.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Checked

`checked` starts the radio chosen. Write it bare, as text or bound, or echo a condition into it:

```blade
<x-form::radio
    name="billing"
    value="yearly"
    :checked="$user->billing === 'yearly'"
/>
```

After a failed submission, the group shows what was submitted instead of `checked`: the radio whose value was sent is
chosen, and the others are not, so people don't have to choose again. Titles and values are escaped, so text from the
request can't add markup to the page. Pass an `HtmlString` as the `title` to keep markup in it.

## Switches and radios

By default the radio is drawn as a switch, a track with a knob that slides across and takes the brand colour once
chosen. Choosing another option of the group turns it off again. Set `switch="false"`, or `switch` to `false` in the
config for every Radio, to show a plain radio instead:

```blade
<x-form::radio
    name="billing"
    value="monthly"
    :switch="false"
/>
```

## Position

| Position | Field                                                                |
|----------|----------------------------------------------------------------------|
| `center` | Sits in the middle of its container, with the error below it.        |
| `left`   | Sits at the start of its container, with the error beside the radio. |

The title takes a fixed width before the radio, so the radios of consecutive fields line up.

## Errors

Each radio shows the validation messages of its `name` using the [Error component](../../Error/docs/README.md), so
every option of an invalid group shows its error. While the field is invalid, the `<label>` carries the `invalid`
attribute. With `invalidated-title` on, the title takes the error colour.

Errors stay until the next submission. With `interactive` on, every option of the group hides its error once any of
them is chosen, so people see the error go away as they fix it. Radios belong to the same group when they share a name
and a form. This needs the field's Alpine data, `form_radio`, which `php artisan form-components:install` registers.
Without it, the field still renders and submits, and its error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::radio
    wire:model="profile.plan"
    value="pro"
/>
```

The field takes its name from the property as written, here `profile.plan`, so it shows the validation messages Livewire
keeps for that property, nested properties and form objects included. Its id is the property with dots swapped for
underscores, followed by the value, `profile_plan_pro`, and its title is its value, `Pro`, or the last part of the
property when it has no value. Modifiers such as `wire:model.live` don't change any of these. A `name` you pass still
wins, written as a slug, and a field with neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Styling

The field takes the font of the page. A chosen radio and a switch turned on take `--fc-primary`, the knob of a switch
turned on takes `--fc-primary-foreground`, and a switch turned off takes `--fc-muted`. Errors take `--fc-danger`. See
[Theming](../../../../docs/theming.md) for every variable. Add your own classes to the radio with `class` and to the
`<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The radio is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
choose it. An invalid radio is marked with `aria-invalid` and described by its error with `aria-describedby`, staying
in step as an interactive error hides and returns.

A switch keeps the real radio in the page, hidden from sight but not from the keyboard or screen readers, so it is
still announced as a radio of its group. The track drawn in its place is hidden from screen readers and shows an
outline while the switch has keyboard focus. The arrow keys move between the options of a group, and Space chooses the
focused one.
