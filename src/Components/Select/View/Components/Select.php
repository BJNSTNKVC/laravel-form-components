<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Select\View\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;
use Stringable;

class Select extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string|null  $name  Name the field submits under, defaulting to its wire:model.
     * @param  string|null  $id  Id of the select, defaulting to its name.
     * @param  Htmlable|string|null  $title  Title naming the field, defaulting to its name.
     * @param  iterable<array-key, mixed>|string|null  $values  Options as comma separated text or an array.
     * @param  iterable<array-key, mixed>|null  $model  Records the options are taken from.
     * @param  string|null  $modelKey  Record attribute used as the option value.
     * @param  string|null  $modelValue  Record attribute used as the option label.
     * @param  string|null  $jsDataKey  Name of the data attribute added to each model option.
     * @param  string|null  $jsDataValue  Record attribute used as the data attribute value.
     * @param  string|null  $placeholder  Text of an empty first option.
     * @param  string|null  $label  Extra classes for the label wrapping the field.
     * @param  string|null  $labelType  Where the title sits: column, row or floating.
     * @param  string|null  $border  Border style: bottom or full.
     * @param  string|null  $borderRadius  Corners of a full border: squared, rounded-s or rounded.
     * @param  bool|string|null  $invalidatedTitle  Whether the title takes the error colour when invalid.
     * @param  bool|string|null  $interactive  Whether the error hides while an option is chosen.
     * @param  bool|string|null  $showIcon  Whether the icon is shown.
     * @param  string|null  $icon  Markup of the icon shown at the end of the select.
     * @param  string|null  $default  Label of the option chosen without old input.
     */
    public function __construct(
        private readonly ?string $name = null,
        private readonly ?string $id = null,
        private readonly Htmlable|string|null $title = null,
        private readonly iterable|string|null $values = null,
        private readonly ?iterable $model = null,
        private readonly ?string $modelKey = null,
        private readonly ?string $modelValue = null,
        public readonly ?string $jsDataKey = null,
        private readonly ?string $jsDataValue = null,
        public readonly ?string $placeholder = null,
        public readonly ?string $label = null,
        public ?string $labelType = null,
        public ?string $border = null,
        public ?string $borderRadius = null,
        public bool|string|null $invalidatedTitle = null,
        public bool|string|null $interactive = null,
        public bool|string|null $showIcon = null,
        public ?string $icon = null,
        private readonly ?string $default = null,
    ) {
        $this->labelType = $labelType ?: config()->string('form_components.label_type');
        $this->border = $border ?: config()->string('form_components.border');
        $this->borderRadius = $borderRadius ?: config()->string('form_components.radius');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->showIcon = filter_var($showIcon ?? config('form_components.icon'), FILTER_VALIDATE_BOOLEAN);
        $this->icon = $this->markup($icon ?: config()->string('form_components.icons.select', ''));
    }

    /**
     * Options given as text or as an array.
     *
     * @param  iterable<array-key, mixed>|string|null  $values
     * @return list<array{value: string, label: string, data: null}>
     */
    private function parse(iterable|string|null $values): array
    {
        $options = [];

        if (is_string($values)) {
            foreach (preg_split('/\s*,\s*/', trim($values), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $value) {
                [$key, $label] = str_contains($value, ':') ? explode(':', $value, 2) : [Str::slug($value), $value];

                $options[] = ['value' => trim($key), 'label' => trim($label), 'data' => null];
            }

            return $options;
        }

        foreach ($values ?? [] as $key => $label) {
            $options[] = ['value' => (string) $key, 'label' => $this->text($label), 'data' => null];
        }

        return $options;
    }

    /**
     * Options taken from the records of a model.
     *
     * @param  iterable<array-key, mixed>  $model
     * @return list<array{value: string, label: string, data: string|null}>
     */
    private function records(iterable $model, string $key, ?string $label, ?string $data): array
    {
        $options = [];

        foreach ($model as $record) {
            $value = $this->text(data_get($record, $key));

            $options[] = [
                'value' => $value,
                'label' => $label === null ? $value : $this->text(data_get($record, $label)),
                'data' => $data === null ? null : $this->text(data_get($record, $data)),
            ];
        }

        return $options;
    }

    /**
     * Mark the options chosen by old input or the default.
     *
     * @return list<array{value: string, label: string, data: string|null, selected: bool}>
     */
    private function choose(string $name): array
    {
        $options = $this->model === null ? $this->parse($this->values) : $this->records($this->model, $this->modelKey ?: 'id', $this->modelValue, $this->jsDataKey ? $this->jsDataValue : null);
        $old = old($name);
        $chosen = match (true) {
            is_scalar($old) => [(string) $old],
            is_array($old) => array_map($this->text(...), array_values($old)),
            default => null,
        };

        return array_map(fn (array $option): array => [
            ...$option,
            'selected' => $chosen === null ? $this->default !== null && $option['label'] === $this->default : in_array($option['value'], $chosen, true),
        ], $options);
    }

    /**
     * Text of a scalar value, or empty text otherwise.
     */
    private function text(mixed $value): string
    {
        return is_scalar($value) || $value instanceof Stringable ? (string) $value : '';
    }

    /**
     * Markup of an icon given as markup, image or SVG file.
     */
    private function markup(string $icon): string
    {
        /** @var list<string> $formats */
        $formats = config()->array('form_components.image_formats', []);

        if (Str::contains($icon, '.svg') && ! in_array('.svg', $formats, true)) {
            return (string) file_get_contents($icon);
        }

        if (Str::contains($icon, $formats)) {
            return '<img src="'.e($icon).'" alt="">';
        }

        return $icon;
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

            return view('form-components::select', [
                'name' => $name,
                'id' => $this->id ?: str_replace('.', '_', $name),
                'title' => $this->title ?: Str::headline($this->name ?? Str::afterLast($name, '.')),
                'options' => $this->choose($name),
            ]);
        };
    }
}
