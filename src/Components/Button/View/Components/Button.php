<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Button\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Id of the button, defaulting to its name in camel case.
     */
    public readonly ?string $id;

    /**
     * Text the button shows without content of its own.
     */
    public readonly string $title;

    /**
     * Corners of the button: squared, rounded-s, rounded-m or rounded.
     */
    public readonly string $borderRadius;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /**
         * Name the id and title are taken from.
         */
        public readonly ?string $name = null,
        ?string $id = null,
        ?string $title = null,
        /**
         * Address that turns the button into a link.
         */
        public readonly ?string $link = null,
        ?string $borderRadius = null,
    ) {
        $this->id = $id ?: ($name === null || $name === '' ? null : Str::camel($name));
        $this->title = $title ?: Str::headline((string) $name);
        $this->borderRadius = $borderRadius ?: config()->string('form_components.button_radius');
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('form-components::button');
    }
}
