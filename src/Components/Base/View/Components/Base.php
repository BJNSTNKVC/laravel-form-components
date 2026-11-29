<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Base\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Base extends Component
{
    /**
     * HTTP method the form submits with.
     */
    public readonly string $method;

    /**
     * Create a new component instance.
     */
    public function __construct(string $method = 'POST')
    {
        $this->method = strtoupper($method);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('form-components::base');
    }
}
