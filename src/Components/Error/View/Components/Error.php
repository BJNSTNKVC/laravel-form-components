<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Error\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Error extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string  $name  Field whose validation messages the component shows.
     */
    public function __construct(
        public readonly string $name,
    ) {}

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('form-components::error');
    }
}
