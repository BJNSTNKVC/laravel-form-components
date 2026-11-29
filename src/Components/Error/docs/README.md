# Error

The Error component shows the validation messages of a field. Every field already renders one below itself, so you
only need it to show a field's messages somewhere else on the page.

| Light                                           | Dark                                          |
|-------------------------------------------------|-----------------------------------------------|
| ![Errors below fields, light](images/light.png) | ![Errors below fields, dark](images/dark.png) |

## Usage

Name the field whose messages it shows:

```blade
<x-form::error name="email" />
```

When the `email` field failed validation, this renders:

```html
<span role="alert">
    <strong>The email field must be a valid email address.</strong>
</span>
```

When it didn't, the component renders nothing.

## Attributes

| Attribute | Default  | Description                                          |
|-----------|----------|------------------------------------------------------|
| `name`    | Required | Field whose validation messages the component shows. |

Every other attribute, such as `id` or `class`, goes on the `<span>` as given.

## Messages

A field that fails several rules shows each message on its own line, in the order Laravel reported them. Messages are
escaped, so text from the request can't add markup to the page.

## Errors of fields

Fields render their error with the Error component, so publishing it changes the errors of every field:

    php artisan components:publish Error

A field gives its error the `id` `<field id>-error` and points its control to it with `aria-describedby`. With
`interactive` on, the field hides its error with the `hidden` attribute while the control holds a value, and shows it
again once the value is removed.

## Styling

Messages take the danger colour, `--fc-danger`, which is red and turns lighter in dark mode. Inside a field, the error
sits below the control and lines up with it. Add your own classes with `class`, which joins the component's own.

## Accessibility

The error has the `alert` role, so screen readers announce it when it appears, as when an interactive field shows it
again. Give a standalone error an `id` and point the control it belongs to at it with `aria-describedby`, so screen
readers read the message along with the control:

```blade
<input
    name="email"
    aria-describedby="email-error"
>

<x-form::error
    name="email"
    id="email-error"
/>
```
