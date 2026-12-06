<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Base\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Base extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string  $method  HTTP method the form submits with.
     */
    public function __construct(
        public string $method = 'POST',
    ) {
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
