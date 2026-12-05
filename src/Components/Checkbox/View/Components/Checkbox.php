<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Checkbox\View\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

class Checkbox extends Component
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
     * Whether the error hides while the checkbox is checked.
     */
    public readonly bool $interactive;

    /**
     * Whether the checkbox is drawn as a switch.
     */
    public readonly bool $switch;

    /**
     * Whether the checkbox starts checked without old input.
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
         * Title naming the field, defaulting to its name.
         */
        private readonly Htmlable|string|null $title = null,
        /**
         * Id of the checkbox, defaulting to its name.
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

            return view('form-components::checkbox', [
                'name' => $name,
                'title' => $this->title ?: Str::headline($this->name ?? Str::afterLast($name, '.')),
                'id' => $this->id ?: str_replace('.', '_', $name),
                'checked' => request()->old() ? request()->old($name) !== null : $this->checked,
            ]);
        };
    }
}
