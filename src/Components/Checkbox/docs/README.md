# Checkbox

The Checkbox component renders a single choice people turn on or off: an `<input type="checkbox">` with its title and
its validation messages, wrapped in a `<label>`. It is drawn as a switch by default, or as a plain checkbox. Its titles
and errors work like the [Input component](../../Input/docs/README.md)'s, though it sits beside its title instead of
taking label types and borders.

| Light                                       | Dark                                      |
|---------------------------------------------|-------------------------------------------|
| ![Checkbox fields, light](images/light.png) | ![Checkbox fields, dark](images/dark.png) |

## Usage

Name the field:

```blade
<x-form::checkbox name="remember_me" />
```

This renders:

```html
<label
    for="remember_me"
    x-data="form_checkbox"
>
    <input
        type="checkbox"
        role="switch"
        id="remember_me"
        name="remember_me"
        aria-labelledby="remember_me-title"
        x-ref="input"
    >

    <i aria-hidden="true"></i>

    <span id="remember_me-title">
        Remember Me
    </span>
</label>
```

## Attributes

| Attribute           | Default                    | Description                                                              |
|---------------------|----------------------------|--------------------------------------------------------------------------|
| `name`              | The `wire:model`           | Name the checkbox is submitted under, written as a slug such as `terms`. |
| `title`             | Name in headline case      | Title naming the field.                                                  |
| `id`                | The name                   | Id of the checkbox. Its title and error take their ids from it.          |
| `position`          | `position` config          | Where the field sits: `left` or `center`.                                |
| `label`             | None                       | Classes added to the `<label>` wrapping the field.                       |
| `invalidated-title` | `invalidated_title` config | Whether the title takes the error colour while the field is invalid.     |
| `interactive`       | `interactive` config       | Whether the error hides while the checkbox is checked.                   |
| `switch`            | `switch` config            | Whether the checkbox is drawn as a switch instead of a plain checkbox.   |
| `checked`           | `false`                    | Whether the checkbox starts checked.                                     |

Every other attribute, such as `value`, `required`, `disabled`, `class` or `wire:model`, goes on the `<input>` as given.
Without a `value`, a checked checkbox submits `on`.

The config values live in `form_components.php`, where every field reads them. Switches such as `interactive` take
`true` or `false`, written as text or bound with `:interactive="false"`, and fall back to the config only when you
leave them out.

## Checked

`checked` starts the checkbox checked. Write it bare, as text or bound, or echo a condition into it:

```blade
<x-form::checkbox
    name="newsletter"
    :checked="$user->subscribed"
/>
```

After a failed submission, the checkbox shows what was submitted instead of `checked`: checked if it was sent, and
unchecked if it was left out, so people don't have to set it again. Titles are escaped, so text from the request can't
add markup to the page. Pass an `HtmlString` as the `title` to keep markup in it.

## Switches and checkboxes

By default the checkbox is drawn as a switch, a track with a knob that slides across and takes the brand colour once
turned on. Set `switch="false"`, or `switch` to `false` in the config for every Checkbox, to show a plain checkbox
instead:

```blade
<x-form::checkbox
    name="terms"
    title="Accept the terms"
    :switch="false"
/>
```

## Position

| Position | Field                                                                   |
|----------|-------------------------------------------------------------------------|
| `center` | Sits in the middle of its container, with the error below it.           |
| `left`   | Sits at the start of its container, with the error beside the checkbox. |

The title takes a fixed width before the checkbox, so the checkboxes of consecutive fields line up.

## Errors

The field shows the validation messages of its `name` using the [Error component](../../Error/docs/README.md). While the
field is invalid, the `<label>` carries the `invalid` attribute. With `invalidated-title` on, the title takes the error
colour.

Errors stay until the next submission. With `interactive` on, the field hides its error once the checkbox is checked and
shows it again once it is unchecked, so people see the error go away as they fix it, for example when they have to
accept terms. This needs the field's Alpine data, `form_checkbox`, which `php artisan form-components:install`
registers. Without it, the field still renders and submits, and its error simply stays.

## Livewire

Bind the field to a Livewire property with `wire:model` and leave out `name`:

```blade
<x-form::checkbox wire:model="profile.terms" />
```

The field takes its name from the property as written, here `profile.terms`, so it shows the validation messages
Livewire keeps for that property, nested properties and form objects included. Its id is the property with dots swapped
for underscores, `profile_terms`, and its title is the last part of the property in headline case, `Terms`. Modifiers
such as `wire:model.live` don't change any of these. A `name` you pass still wins, written as a slug, and a field with
neither a `name` nor a `wire:model` throws an exception when it renders.

Errors Livewire adds or removes after the page loads, such as those of a failed `$this->validate()`, behave like the
ones the page started with, so an `interactive` field hides them while it holds a value.

## Styling

The field takes the font of the page. A checked checkbox and a switch turned on take `--fc-primary`, the knob of a
switch turned on takes `--fc-primary-foreground`, and a switch turned off takes `--fc-muted`. Errors take
`--fc-danger`. See [Theming](../../../../docs/theming.md) for every variable. Add your own classes to the checkbox
with `class` and to the `<label>` with `label`. Consecutive fields space themselves.

## Accessibility

The checkbox is named after its title with `aria-labelledby`, and the `<label>` wrapping it lets a click on the title
toggle it. An invalid checkbox is marked with `aria-invalid` and described by its error with `aria-describedby`,
staying in step as an interactive error hides and returns.

A switch keeps the real checkbox in the page, hidden from sight but not from the keyboard or screen readers, and gives
it `role="switch"`, so it is announced as a switch that is on or off. The track drawn in its place is hidden from
screen readers and shows an outline while the switch has keyboard focus. Space toggles both switches and checkboxes.
