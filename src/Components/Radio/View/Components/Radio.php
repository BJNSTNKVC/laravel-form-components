<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Radio\View\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

class Radio extends Component
{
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
     * Whether the radio starts chosen without old input.
     */
    private readonly bool $checked;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /**
         * Name the field submits under, defaulting to its wire:model.
         */
        private readonly ?string $name = null,
        /**
         * Value the radio submits when chosen.
         */
        public readonly ?string $value = null,
        /**
         * Title naming the option, defaulting to its value or name.
         */
        private readonly Htmlable|string|null $title = null,
        /**
         * Id of the radio, defaulting to its name and value.
         */
        private readonly ?string $id = null,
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
        $this->position = $position ?: config()->string('form_components.position');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->switch = filter_var($switch ?? config('form_components.switch'), FILTER_VALIDATE_BOOLEAN);
        $this->checked = filter_var($checked, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Property the field is bound to with wire:model.
     */
    private function model(): string
    {
        $model = $this->attributes->whereStartsWith('wire:model')->first();

        return is_string($model) ? $model : throw new InvalidArgumentException('Give the field a name or a wire:model attribute.');
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): Closure
    {
        return function (): View {
            $name = $this->name === null ? $this->model() : Str::slug($this->name, '_');

            return view('form-components::radio', [
                'name' => $name,
                'title' => $this->title ?: Str::headline($this->value ?? $this->name ?? Str::afterLast($name, '.')),
                'id' => $this->id ?: str_replace('.', '_', $this->value === null ? $name : $name.'_'.Str::slug($this->value, '_')),
                'checked' => request()->old() ? request()->old($name) === ($this->value ?? 'on') : $this->checked,
            ]);
        };
    }
}
