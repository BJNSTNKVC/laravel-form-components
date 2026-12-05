<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Search\View\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

class Search extends Component
{
    /**
     * Where the title sits: column, row or floating.
     */
    public readonly string $labelType;

    /**
     * Border style: bottom or full.
     */
    public readonly string $border;

    /**
     * Corners of a full border: squared, rounded-s or rounded.
     */
    public readonly string $borderRadius;

    /**
     * Whether the title takes the error colour when invalid.
     */
    public readonly bool $invalidatedTitle;

    /**
     * Whether the error hides while the input holds a value.
     */
    public readonly bool $interactive;

    /**
     * Whether the icon is shown.
     */
    public readonly bool $showIcon;

    /**
     * Whether the button clearing the search renders.
     */
    public readonly bool $searchClearing;

    /**
     * Markup of the button icon that clears the search.
     */
    public readonly string $searchClearIcon;

    /**
     * Markup of the icon shown beside the value.
     */
    public readonly string $icon;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /**
         * Name the field submits under, defaulting to its wire:model.
         */
        private readonly ?string $name = null,
        /**
         * Id of the input, defaulting to its name.
         */
        private readonly ?string $id = null,
        /**
         * Title naming the field, defaulting to its name.
         */
        private readonly Htmlable|string|null $title = null,
        /**
         * Value the input starts with, unless old input exists.
         */
        private readonly ?string $value = null,
        /**
         * Extra classes for the label wrapping the field.
         */
        public readonly ?string $label = null,
        ?string $labelType = null,
        ?string $border = null,
        ?string $borderRadius = null,
        bool|string|null $invalidatedTitle = null,
        bool|string|null $interactive = null,
        bool|string|null $showIcon = null,
        bool|string|null $searchClearing = null,
        ?string $icon = null,
    ) {
        $this->labelType = $labelType ?: config()->string('form_components.label_type');
        $this->border = $border ?: config()->string('form_components.border');
        $this->borderRadius = $borderRadius ?: config()->string('form_components.radius');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->showIcon = filter_var($showIcon ?? config('form_components.icon'), FILTER_VALIDATE_BOOLEAN);
        $this->searchClearing = filter_var($searchClearing ?? config('form_components.search_clearing'), FILTER_VALIDATE_BOOLEAN);
        $this->searchClearIcon = $this->markup(config()->string('form_components.icons.search.clear', ''));
        $this->icon = $this->markup($icon ?: config()->string('form_components.icons.search.icon', ''));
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

            return view('form-components::search', [
                'name' => $name,
                'id' => $this->id ?: str_replace('.', '_', $name),
                'title' => $this->title ?: Str::headline($this->name ?? Str::afterLast($name, '.')),
                'value' => is_string($old = old($name)) ? $old : $this->value,
            ]);
        };
    }
}
