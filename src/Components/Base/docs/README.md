# Base

The Base component renders a `<form>` that sends what Laravel expects: a CSRF token, and any HTTP method you ask for,
including the ones browsers can't send.

## Usage

Wrap your fields in it:

```blade
<x-form::base
    action="{{ route('profile.update') }}"
    method="PUT"
>
    <x-form::input name="name" />

    <x-form::button name="save" />
</x-form::base>
```

This renders:

```html
<form
    action="https://example.com/profile"
    method="POST"
>
    <input type="hidden" name="_token" value="...">
    <input type="hidden" name="_method" value="PUT">
    <!-- Fields -->
</form>
```

## Attributes

| Attribute | Default | Description                                                     |
|-----------|---------|-----------------------------------------------------------------|
| `method`  | `POST`  | HTTP method the form submits with, written in any letter case.  |

Every other attribute, such as `action`, `id`, `class` or `aria-label`, goes on the `<form>` as given. Without an
`action`, the form submits to the current URL.

## Methods

Browsers only send forms with `GET` or `POST`. For `PUT`, `PATCH` and `DELETE`, the form submits with `POST` and adds a
hidden `_method` field, which Laravel reads as the method you asked for.

## CSRF protection

Every form except a `GET` one carries a hidden `_token` field, so Laravel's CSRF protection accepts it. A `GET` form
puts its fields in the URL, so it leaves the token out, keeping it out of browser history, server logs and links
people share.

## Uploading files

Forms with a File field need to send their fields as multipart form data:

```blade
<x-form::base
    action="{{ route('avatar.store') }}"
    enctype="multipart/form-data"
>
    <x-form::file name="avatar" />
</x-form::base>
```

## Styling

The form adds no styles of its own, so it fits into any layout. Fields space themselves.

## Accessibility

The form is a native `<form>`, so browsers and screen readers know how to submit it. Name it with `aria-label` or
`aria-labelledby` when a page has more than one, so screen readers list each as a landmark of its own.
