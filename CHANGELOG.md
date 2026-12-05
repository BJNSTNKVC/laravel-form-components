# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.0.0] - 2026-12-05

### Added

- A changelog recording notable changes for each release.
- CSS variables for the brand colour, field colours, error colour, font and corner radii, so components can match an app without overriding its stylesheet.
- Dark mode, applied inside a `dark` class or a dark `color-scheme`.
- Component behaviour runs on Alpine.js, which the app provides. Each field ships its own Alpine data, e.g. `form_password`, as a self-contained script in its own folder that the app registers with `Alpine.data()`, so revealing a password, clearing a search, growing a textarea, naming a chosen file and hiding errors on input keep working for components added after the page loads, e.g. by Livewire. Templates only name the data and its refs, the script wires up the behaviour.
- `interactive` attribute on every field and `auto-expand` attribute on the Textarea component, overriding the `interactive` and `auto_expand` config values for a single component.
- Pages that render a component link its stylesheet on their own, at the start of their `<head>`, so nothing needs publishing or adding to a layout. The package serves the stylesheet from its own route, versioned by its contents, and the link carries the CSP nonce set with `Vite::useCspNonce()`. Turn it off with the `inject_styles` config value.
- `resources/js/index.js`, which exports every field's Alpine data under its file name, e.g. `password`, so an app can import them all as one namespace.
- `form-components:install` command, which registers each field's Alpine data in the script that starts Alpine, waits for Alpine when Livewire brings it, and adds Alpine to apps without it.
- `components:publish` copies a component's script into `resources/js/components/form` along with its class and view, and switches the app's Alpine registration to the copy. `components:restore` switches it back, and `--delete` removes the copied script too. `form-components:install` registers copied scripts in place of the package ones.
- Every field tells assistive technology its title, whether it is invalid and which error belongs to it. The control is named after its title, and an invalid control is marked with `aria-invalid` and described by its error, staying in step as interactive errors hide and return.
- Text the components show on their own, such as the Password and Search button names and the number of files a File field shows, comes from translation files under the `form-components` namespace, which apps can publish with the `form-lang` tag to change or translate.
- A docs page for the Base component.
- A docs page for the Error component.
- A docs page for the Input component.
- A docs page for the Email component.
- A docs page for the Password component.
- A docs page for the Search component.
- A docs page for the Textarea component.
- A docs page for the Select component.
- A docs page for the Checkbox component.
- A docs page for the Radio component.
- `value` attribute on the Radio component, so radios sharing a name form a group. Each radio takes its id from its name and value, e.g. `plan_pro`, and its title from its value.
- A docs page for the File component.
- Keyboard focus on a File field draws an outline around it, since its file input doesn't show.
- A docs page for the Date component.
- A docs page for the Time component.
- A docs page for the Date-Time component.
- A docs page for the Button component.
- Every field binds to a Livewire property with `wire:model` alone. Without a `name`, it takes its name from the property as written, e.g. `profile.firstName`, so it shows the errors Livewire keeps for nested properties and form objects, with the id `profile_firstName` and the title `First Name`.
- Errors Livewire adds or removes after the page loads hide while an `interactive` field holds a value, like the ones the page started with.
- Guides for installation, configuration, theming and publishing components, and a contributing guide for working on the package locally.
- An upgrade guide listing every breaking change since 1.x and what to do about it.
- AI guidelines and a `form-components-development` skill for [Laravel Boost](https://github.com/laravel/boost), so AI assistants use the components and their attributes as documented.

### Changed

- Each component is its own module folder under `src/Components`, laid out like a Laravel app with `View/Components`, `resources/views` and `Tests`.
- Component classes moved from `Bjnstnkvc\FormComponents\View\Components\Form` to `Bjnstnkvc\FormComponents\Components\<Name>\View\Components`, e.g. `Bjnstnkvc\FormComponents\Components\Input\View\Components\Input`.
- Component views are named `form-components::<name>` instead of `form-components::form.<name>`.
- Component styles are rebuilt on Tailwind CSS 4 as `fc:` prefixed utility classes in each component's template, compiled into the shipped stylesheet. It has no preflight or unprefixed classes and keeps its utilities out of cascade layers, so it never resets or clashes with an app's own styles, Tailwind included.
- Focused fields no longer glow around their border.
- Fields have no fill of their own and show the page behind them in light and dark mode, leaving their border and text to mark them. Set `--fc-field` to give them one.
- Fields and buttons use the font of the page instead of the browser's form font.
- Checked switches, checkboxes and radios take the brand colour, black by default, instead of green and the browser's blue.
- The Textarea component's `autoexpand` attribute is renamed to `auto-expand`.
- Clearing a Search with its clear button fires an `input` event, as deleting its text does.
- `@componentStyles` links to the stylesheet the package serves instead of a published copy, adds the CSP nonce, and keeps a page from linking the stylesheet twice.
- `components:publish` publishes the config when the app has none, instead of failing.
- The Password visibility icons and the Search clear icon are buttons named "Show password", "Hide password" and "Clear search", reachable from the keyboard. Pressing one keeps focus in the field.
- Switches stay reachable from the keyboard and screen readers, show an outline on keyboard focus, and Checkbox switches are announced as switches.
- Field icons are hidden from screen readers, and image icons have an empty `alt` instead of one like "Email icon".
- The text showing a File field's chosen files is left out of the tab order and hidden from screen readers, which hear the file input instead.
- The Base component's `action` is optional, so a form without one submits to the current URL, and its `action` and `id` reach the `<form>` as plain attributes.
- An Input without a `title` takes it from its name in headline case, e.g. `First Name` for `first_name` instead of `First_name`.
- Input titles are escaped like the rest of the field. Pass an `HtmlString` to keep markup in a title, and the placeholder shows its text alone.
- A `type` or `placeholder` given to an Input replaces its own instead of rendering a second attribute.
- An Email field takes its title from its name in headline case and escapes it like an Input, and a `type` or `placeholder` given to it replaces its own.
- A Password field does the same with its title, `type` and `placeholder`.
- A Search field does the same with its title, `type` and `placeholder`.
- A Textarea field does the same with its title and `placeholder`, and a `rows` given to it replaces its own.
- An auto-expanding Textarea fits the text it starts with, such as old input, when the page loads instead of only once typed in.
- A Select field takes its title from its name in headline case and escapes it like an Input.
- A floating Select title rests while the empty placeholder option is chosen, read from the chosen option instead of a `value` attribute on the `<select>`, so a select without a placeholder shows its title risen above the option it starts on.
- A Select's `values` given as an array or collection keep their keys as option values instead of turning them into slugs, and only the first colon of an option written as text separates its value, so its text can hold more.
- A Select's `default` chooses the option whose text it matches exactly instead of treating it as a wildcard pattern.
- A Select with `show-icon="false"` hides its arrow and shows the browser's own instead of ignoring the switch.
- A Checkbox field takes its title from its name in headline case and escapes it like an Input.
- A Radio field does the same with its title, and an interactive Radio hides the error of every option in its group once any of them is chosen.
- The Radio component's public `value` property holds the value the radio submits instead of whether old input checked it.
- A File field takes its title from its name in headline case and escapes it like an Input.
- A File field's `class` and `placeholder` go on the text showing the chosen files, and every other attribute goes on the file input only, instead of both inputs getting all of them.
- A File field's `value` shows until a file is chosen and comes back once the choice is removed. It is no longer put on the file input, which browsers ignore, and old input no longer replaces it, as files are never kept as old input.
- A Date field takes its title from its name in headline case and escapes it like an Input.
- A Time field takes its title from its name in headline case and escapes it like an Input.
- A Date-Time field takes its title from its name in headline case and escapes it like an Input.
- A Date-Time field writes its `value` as a local date and time, such as `2026-02-15T18:30:00`, the way the browser submits it, instead of with a space before the time.
- A Button without a `title` takes it from its name in headline case, e.g. `Save Changes` for `save_changes` instead of `Save_changes`, and escapes it. Give the button content of its own to show markup.
- A `type` given to a Button replaces its own `submit` instead of rendering a second `type`.
- Buttons and Button links show an outline in the brand colour on keyboard focus.
- The README is a short landing page with light and dark artwork, a quick start and links to each component's docs and the guides.

### Fixed

- File fields show their title as a placeholder, and floating File titles rise once a file is chosen.
- A field given its own `id` is labelled by its title, instead of by a label pointing at its name.
- The border no longer runs through the floating title of a fully bordered field, it opens a notch around the title instead.
- `components:publish` and `components:restore` write to `app/View/Components/Form` and `resources/views/components/form` on every platform instead of creating backslash-named files, and switch the component imports in the published config.
- With `invalidated-title` on, emptying a Password, Textarea, Select, Date, Time, Date & Time, Checkbox or Radio field marks its title invalid again, as it already did for the other fields.
- Clearing a Search with its clear button brings its error back, as deleting its text does.
- Fields show their errors with a published Error component instead of always using the package one.
- `components:publish` and `components:restore` clear compiled views, so components already rendered pick up a published or restored component straight away.
- `components:restore` no longer fails when no component has been published.
- Base components sending `GET` leave out the CSRF token, so it no longer ends up in the URL.
- The Base component reads `method` in any letter case, so `method="get"` sends a `GET` form instead of spoofing it as `POST`.
- A Base component without an `id` no longer renders an empty `id` attribute.
- An Input bound with `:interactive="false"`, `:invalidated-title="false"` or `:show-icon="false"` turns the switch off instead of falling back to the config.
- An Input shows old input of `0` instead of its `value`.
- An Input's image icon escapes its path in the `src` attribute.
- The Email component gets the same fixes: bound `false` switches turn off, old input of `0` shows, and image icon paths are escaped.
- The Password component gets them too, including `:password-visibility="false"`, which turns the show and hide button off instead of falling back to the config.
- A Password field's lock icon is hidden from screen readers, like the other field icons.
- The Search component gets the same fixes, including `:search-clearing="false"`, which turns the clear button off instead of falling back to the config, and its magnifier icon is hidden from screen readers too.
- The Textarea component gets the same fixes, including `:auto-expand="false"`, which keeps the textarea's height instead of falling back to the config.
- A Textarea's value is escaped, so text from the request can no longer close the textarea and add markup to the page.
- The Select component gets the same fixes: bound `false` switches turn off and image icon paths are escaped.
- A Select written with `values` as text chooses the submitted option again after a failed submission, instead of falling back to its `default`.
- A `multiple` Select submits every chosen option under `name[]` and chooses them all again after a failed submission, instead of submitting only one.
- A Select's data attribute values are quoted, so a value with a space no longer breaks the option.
- The Checkbox component gets the same fix for bound `false` switches, including `:switch="false"`, which draws a plain checkbox instead of falling back to the config.
- A Checkbox given `checked` shows what was submitted after a failed submission, staying unchecked when people unchecked it, instead of checking itself again.
- A Checkbox switch on the left no longer covers the start of its error, and a centred switch sits in the middle of its container.
- The Radio component gets the same fixes for bound `false` switches and for switch placement.
- After a failed submission, only the Radio whose value was submitted is chosen again, instead of every radio of the group, and a Radio given `checked` stays unchosen when another option was submitted.
- The File component gets the same fixes: bound `false` switches turn off and image icon paths are escaped.
- A `multiple` File field submits every chosen file under `name[]` instead of only the last one.
- The Date component gets the same fixes: bound `false` switches turn off and image icon paths are escaped.
- The Time component gets the same fixes: bound `false` switches turn off and image icon paths are escaped.
- A Time field given a `step` renders that `step` only, instead of next to its default `step="1"`.
- The Date-Time component gets the same fixes: bound `false` switches turn off and image icon paths are escaped.
- A Date-Time field given a `step` renders that `step` only, instead of next to its default `step="1"`.
- A Button without a `name` or `id` no longer renders an empty `id` attribute.

### Removed

- The `label-type`, `border-radius`, `position`, `with-icon`, `with-visibility` and `with-clearing` attributes and the `form-group__*`, `form-btn`, `btn-*` and `tg-*` classes that only served the old stylesheet.
- The global script that wired up behaviour once on page load, the `form-group__*` and `fc-is-invalid` classes it relied on, and the `interactive`, `invalidated-title`, `autoexpand` and `border` attributes it read from fields.
- The `@componentScripts` directive, the `form-scripts` publish tag and the `form-components.js` script, as apps register each field's Alpine data themselves.
- The `form-styles` and `form-resources` publish tags and the `publish_path` config value, as the package serves its own stylesheet.
- The `renderVisibilityIcon()` method of the Password component and the `renderSearchIcon()` method of the Search component, as their icons no longer need a class injected.
- The `fc-form` class on the Base component, which only served the old stylesheet.
- The public `renderIcon()` method of the Input component, which only prepared its icon.
- The public `renderIcon()` method of the Email component, for the same reason.
- The public `renderIcon()` method of the Password component, for the same reason.
- The public `renderIcon()` method of the Search component, for the same reason.
- The public `renderIcon()` method of the Textarea component, for the same reason.
- The public `renderIcon()` method of the Select component, for the same reason.
- The `value` attribute the Select component put on its `<select>`, which HTML doesn't define.
- The public `value` property of the Checkbox component, which only held whether old input checked it.
- The public `renderIcon()` method of the File component, which only prepared its icon.
- The public `renderIcon()` method of the Date component, for the same reason.
- The public `renderIcon()` method of the Time component, for the same reason.
- The public `renderIcon()` method of the Date-Time component, for the same reason.

## [1.5.1] - 2023-02-25

### Changed

- Select component: the `js-set` and `js-key` attributes are renamed to `js-data-key` and `js-data-value`.

## [1.5.0] - 2022-11-15

### Added

- Form component.
- `checked` attribute for the Checkbox and Radio components.
- `switch` attribute for the Checkbox and Radio components, which renders them as switches.

## [1.4.6] - 2022-11-13

### Fixed

- Incorrect padding on components.

## [1.4.5] - 2022-11-13

### Fixed

- Missing CSS files in the release.

## [1.4.4] - 2022-11-13

### Added

- `js-set` and `js-key` attributes for the Select component, which add data attributes to its options.

### Changed

- The Button component's `name` attribute is no longer required.
- Minor CSS adjustments.

## [1.4.3] - 2022-09-14

### Changed

- Component configuration moved from `.env` to the `form_components.php` config file.

## [1.4.2] - 2022-09-12

### Changed

- The `Views` namespace is renamed to `View` to match Laravel's naming convention.

## [1.4.1] - 2022-09-11

### Fixed

- The Email component displays the correct icon.

## [1.4.0] - 2022-09-10

### Added

- Email and Search components.
- Icons can be passed to components as an attribute.

## [1.3.1] - 2022-09-05

### Fixed

- Padding of the File component icon.

## [1.3.0] - 2022-09-04

### Added

- File component.

## [1.2.1] - 2022-08-29

### Removed

- Unused imports from the service provider.

## [1.2.0] - 2022-08-29

### Added

- `border` and `border-radius` attributes.

### Changed

- Cleaned up the components' HTML and CSS structure.

## [1.1.2] - 2022-08-21

### Changed

- README adjustments.

## [1.1.1] - 2022-08-21

### Changed

- README adjustments.

## [1.1.0] - 2022-08-21

### Added

- Option to give a component's title an invalidated look.

## [1.0.0] - 2022-08-15

### Added

- Button, Checkbox, Date, DateTime, Error, Input, Password, Radio, Select, Textarea and Time components.

[Unreleased]: https://github.com/BJNSTNKVC/laravel-form-components/compare/2.0.0...HEAD
[2.0.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.5.1...2.0.0
[1.5.1]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.5.0...1.5.1
[1.5.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.6...1.5.0
[1.4.6]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.5...1.4.6
[1.4.5]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.4...1.4.5
[1.4.4]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.3...1.4.4
[1.4.3]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.2...1.4.3
[1.4.2]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.1...1.4.2
[1.4.1]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.4.0...1.4.1
[1.4.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.3.1...1.4.0
[1.3.1]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.3.0...1.3.1
[1.3.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.2.1...1.3.0
[1.2.1]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.2.0...1.2.1
[1.2.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.1.2...1.2.0
[1.1.2]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/BJNSTNKVC/laravel-form-components/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/BJNSTNKVC/laravel-form-components/releases/tag/1.0.0
