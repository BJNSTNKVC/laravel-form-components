<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Textarea\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TextareaTest extends TestCase
{
    #[Test]
    public function it_renders_a_textarea(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertSee('<label', false)
            ->assertSee('for="bio"', false)
            ->assertSee('<textarea', false)
            ->assertSee('id="bio"', false)
            ->assertSee('name="bio"', false)
            ->assertSee('rows="2"', false);
    }

    #[Test]
    public function it_sizes_the_textarea_by_its_rows(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertSee('fc:h-auto fc:min-h-10 fc:py-2 fc:resize-none');
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['bio' => 'The bio field is required.'])
            ->blade('<x-form::textarea name="bio" />')
            ->assertSee('x-data="form_textarea"', false)
            ->assertSee('x-ref="textarea"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_textarea(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" class="profile-bio" maxlength="500" wire:model="bio" required />')
            ->assertSee('profile-bio"', false)
            ->assertSee('maxlength="500"', false)
            ->assertSee('wire:model="bio"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    #[DataProvider('replacedAttributes')]
    public function it_lets_attributes_replace_its_own(string $attribute, string $default): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" '.$attribute.' />')
            ->assertSee($attribute, false)
            ->assertDontSee($default, false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['bio' => 'The bio field is required.'])
            ->blade('<x-form::textarea name="bio" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="bio"'], false)
            ->assertSeeInOrder(['id="bio-error"', 'The bio field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::textarea name="bio" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
    }

    #[Test]
    public function it_shows_the_title_as_its_placeholder(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="About you" />')
            ->assertSee('placeholder="About you"', false)
            ->assertSeeInOrder(['id="bio-title"', 'About you'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :title="$title" />', ['title' => '<b>Bio</b>'])
            ->assertSee('&lt;b&gt;Bio&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :title="$title" />', ['title' => new HtmlString('<b>Bio</b>')])
            ->assertSee('<b>Bio</b>', false)
            ->assertSee('placeholder="Bio"', false);
    }

    #[Test]
    public function it_fills_in_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" value="Hello" />')
            ->assertSee('>Hello</textarea>', false);
    }

    #[Test]
    public function it_keeps_the_line_breaks_of_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :value="$value" />', ['value' => "Line one\nLine two"])
            ->assertSee(">Line one\nLine two</textarea>", false);
    }

    #[Test]
    public function it_fills_in_old_input(): void
    {
        $this->withOldInput(['bio' => 'Goodbye'])
            ->withViewErrors(['bio' => 'The bio field must be at least 10 characters.'])
            ->blade('<x-form::textarea name="bio" value="Hello" />')
            ->assertSee('>Goodbye</textarea>', false);
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :value="$value" />', ['value' => '</textarea><script>'])
            ->assertSee('>&lt;/textarea&gt;&lt;script&gt;</textarea>', false)
            ->assertDontSee('<script>', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_hides_the_placeholder_behind_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" label-type="floating" />')
            ->assertSee('fc:focus:placeholder:text-transparent');
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Bio</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_typing_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_no_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_a_given_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false)
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" title="Bio" icon="/icons/bio.png" />')
            ->assertSee('<img src="/icons/bio.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
    }

    #[Test]
    #[DataProvider('paddings')]
    public function it_makes_room_for_the_icon(string $border, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" border="'.$border.'" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSee($padding, false);
    }

    #[Test]
    public function it_leaves_no_room_without_an_icon(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::textarea name="bio" />');

        $this->assertDoesNotMatchRegularExpression('/fc:pr-/', $view);
    }

    #[Test]
    public function it_keeps_its_height_while_typing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" />')
            ->assertDontSee('data-auto-expand', false);
    }

    #[Test]
    #[DataProvider('autoExpandSwitches')]
    public function it_grows_while_typing_when_auto_expanding(string $attributes, bool $config): void
    {
        config(['form_components.auto_expand' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" '.$attributes.' />')
            ->assertSee('data-auto-expand', false);
    }

    #[Test]
    public function it_keeps_its_height_when_switched_off(): void
    {
        config(['form_components.auto_expand' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::textarea name="bio" :auto-expand="false" />')
            ->assertDontSee('data-auto-expand', false);
    }

    /**
     * Attributes replacing the textarea's own, with the replaced one.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function replacedAttributes(): iterable
    {
        yield 'placeholder' => ['placeholder="Tell us about yourself"', 'placeholder="Bio"'];
        yield 'rows' => ['rows="6"', 'rows="2"'];
    }

    /**
     * Label types, with the grid areas they lay out.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function labelTypes(): iterable
    {
        yield 'column' => ['column', "fc:[grid-template-areas:'title'_'input'_'error']"];
        yield 'row' => ['row', "fc:[grid-template-areas:'title_input'_'._error']"];
        yield 'floating' => ['floating', "fc:[grid-template-areas:'input'_'error']"];
    }

    /**
     * Attributes that render a border without a notch.
     *
     * @return iterable<string, array{string}>
     */
    public static function unnotchedBorders(): iterable
    {
        yield 'full border only' => ['border="full"'];
        yield 'floating title only' => ['label-type="floating"'];
    }

    /**
     * Border radii, with the class rounding the border.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function radii(): iterable
    {
        yield 'squared' => ['squared', 'fc:rounded-none'];
        yield 'rounded-s' => ['rounded-s', 'fc:rounded-small'];
        yield 'rounded' => ['rounded', 'fc:rounded-pill'];
    }

    /**
     * Ways of making errors disappear on input.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function interactiveSwitches(): iterable
    {
        yield 'attribute' => ['interactive="true"', false];
        yield 'config' => ['', true];
    }

    /**
     * Borders, with the padding keeping the text clear of the icon.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function paddings(): iterable
    {
        yield 'bottom' => ['bottom', 'fc:pr-6'];
        yield 'full' => ['full', 'fc:pr-10'];
    }

    /**
     * Ways of making the textarea grow while typing.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function autoExpandSwitches(): iterable
    {
        yield 'attribute' => ['auto-expand="true"', false];
        yield 'config' => ['', true];
    }
}
