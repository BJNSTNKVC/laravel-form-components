<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Password\View\Components;

use Closure;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

class Password extends Component
{
    /**
     * Markup of the button icon that shows the password.
     */
    public readonly string $showPasswordIcon;

    /**
     * Markup of the button icon that hides the password.
     */
    public readonly string $hidePasswordIcon;

    /**
     * Create a new component instance.
     *
     * @param  string|null  $name  Name the field submits under, defaulting to its wire:model.
     * @param  string|null  $id  Id of the input, defaulting to its name.
     * @param  Htmlable|string|null  $title  Title naming the field, defaulting to its name.
     * @param  string|null  $value  Value the input starts with, unless old input exists.
     * @param  string|null  $label  Extra classes for the label wrapping the field.
     * @param  string|null  $labelType  Where the title sits: column, row or floating.
     * @param  string|null  $border  Border style: bottom or full.
     * @param  string|null  $borderRadius  Corners of a full border: squared, rounded-s or rounded.
     * @param  bool|string|null  $invalidatedTitle  Whether the title takes the error colour when invalid.
     * @param  bool|string|null  $interactive  Whether the error hides while the input holds a value.
     * @param  bool|string|null  $showIcon  Whether the icon is shown.
     * @param  string|null  $icon  Markup of the icon shown beside the value.
     * @param  bool|string|null  $passwordVisibility  Whether the buttons showing and hiding the password render.
     */
    public function __construct(
        private readonly ?string $name = null,
        private readonly ?string $id = null,
        private readonly Htmlable|string|null $title = null,
        private readonly ?string $value = null,
        public readonly ?string $label = null,
        public ?string $labelType = null,
        public ?string $border = null,
        public ?string $borderRadius = null,
        public bool|string|null $invalidatedTitle = null,
        public bool|string|null $interactive = null,
        public bool|string|null $showIcon = null,
        public ?string $icon = null,
        public bool|string|null $passwordVisibility = null,
    ) {
        $this->labelType = $labelType ?: config()->string('form_components.label_type');
        $this->border = $border ?: config()->string('form_components.border');
        $this->borderRadius = $borderRadius ?: config()->string('form_components.radius');
        $this->invalidatedTitle = filter_var($invalidatedTitle ?? config('form_components.invalidated_title'), FILTER_VALIDATE_BOOLEAN);
        $this->interactive = filter_var($interactive ?? config('form_components.interactive'), FILTER_VALIDATE_BOOLEAN);
        $this->showIcon = filter_var($showIcon ?? config('form_components.icon'), FILTER_VALIDATE_BOOLEAN);
        $this->icon = $this->markup($icon ?: config()->string('form_components.icons.password.icon', ''));
        $this->passwordVisibility = filter_var($passwordVisibility ?? config('form_components.password_visibility'), FILTER_VALIDATE_BOOLEAN);
        $this->showPasswordIcon = $this->markup(config()->string('form_components.icons.password.show', ''));
        $this->hidePasswordIcon = $this->markup(config()->string('form_components.icons.password.hide', ''));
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

            return view('form-components::password', [
                'name' => $name,
                'id' => $this->id ?: str_replace('.', '_', $name),
                'title' => $this->title ?: Str::headline($this->name ?? Str::afterLast($name, '.')),
                'value' => is_string($old = old($name)) ? $old : $this->value,
            ]);
        };
    }
}
