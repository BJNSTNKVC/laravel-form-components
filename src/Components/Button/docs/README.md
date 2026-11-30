# Button

The Button component renders the button that submits a form, or a link drawn as one. It is filled with the brand
colour, sits in the middle of its container, and turns its colours around while the pointer is over it.

| Light                               | Dark                              |
|-------------------------------------|-----------------------------------|
| ![Buttons, light](images/light.png) | ![Buttons, dark](images/dark.png) |

## Usage

Name the button:

```blade
<x-form::button name="save_changes" />
```

This renders:

```html
<button
    type="submit"
    id="saveChanges"
>
    Save Changes
</button>
```

The name gives the button its `id` and its text. It isn't submitted with the form.

## Attributes

| Attribute       | Default                | Description                                                              |
|-----------------|------------------------|--------------------------------------------------------------------------|
| `name`          | None                   | Name the id and title are taken from.                                    |
| `id`            | Name in camel case     | Id of the button. Without a name or an `id`, the button has none.        |
| `title`         | Name in headline case  | Text the button shows when it has no content of its own.                 |
| `link`          | None                   | Address that turns the button into a link to it.                         |
| `border-radius` | `button_radius` config | Corners of the button: `squared`, `rounded-s`, `rounded-m` or `rounded`. |

Every other attribute, such as `type`, `form`, `disabled`, `class`, `aria-label` or `wire:click`, goes on the
`<button>` as given:

```blade
<x-form::button
    name="preview"
    type="button"
    wire:click="preview"
/>
```

The button takes `type="submit"` unless you give it another `type`, such as `button` for one that runs a script
without submitting. The config values live in `form_components.php`.

## Content

The button shows its title, escaped like the rest of the page. Give it content of its own to show markup instead, such
as an icon next to its text:

```blade
<x-form::button name="download">
    <svg aria-hidden="true">...</svg>
    Download
</x-form::button>
```

The content replaces the title, so a button with content needs no `name` or `title`.

## Links

Give the button a `link` to render an `<a>` with that address, drawn the same way. Use one where the button goes to
another page instead of submitting a form, such as a "Cancel" next to a "Save":

```blade
<x-form::button
    title="Cancel"
    link="{{ route('profile.show') }}"
/>
```

Other attributes, such as `target` or `rel`, go on the `<a>`. A link has no `type` and can't be `disabled`.

## Corners

`border-radius` sets the corners: `squared` for none, `rounded-s` and `rounded-m` for small and medium ones, and
`rounded` for a pill, the default. Change `button_radius` in the config to give every button other corners:

```blade
<x-form::button
    name="continue"
    border-radius="squared"
/>
```

## Disabled buttons

A `disabled` button greys out, ignores the pointer and can't be focused or pressed:

```blade
<x-form::button
    name="publish"
    disabled
/>
```

## Styling

The button takes the font of the page, its fill from `--fc-primary` and its text from `--fc-primary-foreground`, black
and white by default and the other way round in dark mode. A disabled button takes `--fc-muted`. The corners take
`--fc-radius-small`, `--fc-radius-medium` and `--fc-radius-pill`. See [Theming](../../../../README.md#theming) for
every variable. Add your own classes with `class`, which join the button's own.

## Accessibility

The button is a native `<button>`, or a native `<a>` with a `link`, so it works with the keyboard and screen readers
read its text. Keyboard focus draws an outline in the brand colour around it. Give a button whose content has no text,
such as an icon only, a name with `aria-label`:

```blade
<x-form::button aria-label="Delete">
    <svg aria-hidden="true">...</svg>
</x-form::button>
```
