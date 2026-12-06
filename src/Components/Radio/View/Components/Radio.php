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
     * Create a new component instance.
     *
     * @param  string|null  $name  Name the field submits under, defaulting to its wire:model.
     * @param  string|null  $value  Value the radio submits when chosen.
     * @param  Htmlable|string|null  $title  Title naming the option, defaulting to its value or name.
     * @param  string|null  $id  Id of the radio, defaulting to its name and value.
     * @param  string|null  $position  Where the field sits: left or center.
     * @param  string|null  $label  Extra classes for the label wrapping the field.
     * @param  bool|string|null  $invalidatedTitle  Whether the title takes the error colour when invalid.
     * @param  bool|string|null  $interactive  Whether the error hides once an option is chosen.
     * @param  bool|string|null  $switch  Whether the radio is drawn as a switch.
     * @param  bool|string|null  $checked  Whether the radio starts chosen without old input.
     */
    public function __construct(
        private readonly ?string $name = null,
        public readonly ?string $value = null,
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

            return view('form-components::radio', [
                'name' => $name,
                'title' => $this->title ?: Str::headline($this->value ?? $this->name ?? Str::afterLast($name, '.')),
                'id' => $this->id ?: str_replace('.', '_', $this->value === null ? $name : $name.'_'.Str::slug($this->value, '_')),
                'checked' => request()->old() ? request()->old($name) === ($this->value ?? 'on') : filter_var($this->checked, FILTER_VALIDATE_BOOLEAN),
            ]);
        };
    }
}
