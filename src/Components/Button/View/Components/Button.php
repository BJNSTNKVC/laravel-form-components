<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Button\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string|null  $name  Name the id and title are taken from.
     * @param  string|null  $id  Id of the button, defaulting to its name in camel case.
     * @param  string|null  $title  Text the button shows without content of its own.
     * @param  string|null  $link  Address that turns the button into a link.
     * @param  string|null  $borderRadius  Corners of the button: squared, rounded-s, rounded-m or rounded.
     */
    public function __construct(
        public readonly ?string $name = null,
        public ?string $id = null,
        public ?string $title = null,
        public readonly ?string $link = null,
        public ?string $borderRadius = null,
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
