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
     * Create a new component instance.
     *
     * @param  string|null  $name  Name the field submits under, defaulting to its wire:model.
     * @param  Htmlable|string|null  $title  Title naming the field, defaulting to its name.
     * @param  string|null  $id  Id of the checkbox, defaulting to its name.
     * @param  string|null  $position  Where the field sits: left or center.
     * @param  string|null  $label  Extra classes for the label wrapping the field.
     * @param  bool|string|null  $invalidatedTitle  Whether the title takes the error colour when invalid.
     * @param  bool|string|null  $interactive  Whether the error hides while the checkbox is checked.
     * @param  bool|string|null  $switch  Whether the checkbox is drawn as a switch.
     * @param  bool|string|null  $checked  Whether the checkbox starts checked without old input.
     */
    public function __construct(
        private readonly ?string $name = null,
        private readonly Htmlable|string|null $title = null,
        private readonly ?string $id = null,
        public ?string $position = null,
        public readonly ?string $label = null,
        public bool|string|null $invalidatedTitle = null,
        public bool|string|null $interactive = null,
        public bool|string|null $switch = null,
        private readonly bool|string|null $checked = null,
    ) {
        $this->position = $position ?: config()->string('form_components.position');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->switch = filter_var($switch ?? config('form_components.switch'), FILTER_VALIDATE_BOOLEAN);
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
                'checked' => request()->old() ? request()->old($name) !== null : filter_var($this->checked, FILTER_VALIDATE_BOOLEAN),
            ]);
        };
    }
}
