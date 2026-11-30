<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Radio\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Radio extends Component
{
    /**
     * Name the group submits its chosen value under.
     */
    public readonly string $name;

    /**
     * Title naming the option, defaulting to its value or name.
     */
    public readonly string $title;

    /**
     * Id of the radio, defaulting to its name and value.
     */
    public readonly string $id;

    /**
     * Where the field sits: left or center.
     */
    public readonly string $position;

    /**
     * Whether the title takes the error colour when invalid.
     */
    public readonly bool $invalidatedTitle;

    /**
     * Whether the error hides once an option is chosen.
     */
    public readonly bool $interactive;

    /**
     * Whether the radio is drawn as a switch.
     */
    public readonly bool $switch;

    /**
     * Whether the radio starts chosen, preferring old input.
     */
    public readonly bool $checked;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $name,
        /**
         * Value the radio submits when chosen.
         */
        public readonly ?string $value = null,
        ?string $title = null,
        ?string $id = null,
        ?string $position = null,
        /**
         * Extra classes for the label wrapping the field.
         */
        public readonly ?string $label = null,
        bool|string|null $invalidatedTitle = null,
        bool|string|null $interactive = null,
        bool|string|null $switch = null,
        bool|string|null $checked = null,
    ) {
        $this->name = Str::slug($name, '_');
        $this->title = $title ?: Str::headline($value ?? $name);
        $this->id = $id ?: ($value === null ? $this->name : $this->name.'_'.Str::slug($value, '_'));
        $this->position = $position ?: config()->string('form_components.position');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->switch = filter_var($switch ?? config('form_components.switch'), FILTER_VALIDATE_BOOLEAN);
        $this->checked = request()->old() ? request()->old($this->name) === ($value ?? 'on') : filter_var($checked, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('form-components::radio');
    }
}
