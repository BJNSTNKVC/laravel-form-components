<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Email\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class EmailTest extends TestCase
{
    #[Test]
    public function it_renders_an_email_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" />')
            ->assertSee('<label', false)
            ->assertSee('for="email"', false)
            ->assertSee('type="email"', false)
            ->assertSee('id="email"', false)
            ->assertSee('name="email"', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['email' => 'The email field is required.'])
            ->blade('<x-form::email name="email" />')
            ->assertSee('x-data="form_email"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" class="contact" autocomplete="email" wire:model="email" required />')
            ->assertSee('contact"', false)
            ->assertSee('autocomplete="email"', false)
            ->assertSee('wire:model="email"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    #[DataProvider('replacedAttributes')]
    public function it_lets_attributes_replace_its_own(string $attribute, string $default): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" '.$attribute.' />')
            ->assertSee($attribute, false)
            ->assertDontSee($default, false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['email' => 'The email field is required.'])
            ->blade('<x-form::email name="email" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="email"'], false)
            ->assertSeeInOrder(['id="email-error"', 'The email field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::email name="email" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
    }

    #[Test]
    public function it_shows_the_title_as_its_placeholder(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Work email" />')
            ->assertSee('placeholder="Work email"', false)
            ->assertSeeInOrder(['id="email-title"', 'Work email'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" :title="$title" />', ['title' => '<b>Email</b>'])
            ->assertSee('&lt;b&gt;Email&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" :title="$title" />', ['title' => new HtmlString('<b>Email</b>')])
            ->assertSee('<b>Email</b>', false)
            ->assertSee('placeholder="Email"', false);
    }

    #[Test]
    public function it_fills_in_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" value="freddie@example.com" />')
            ->assertSee('value="freddie@example.com"', false);
    }

    #[Test]
    public function it_fills_in_old_input(): void
    {
        $this->withOldInput(['email' => 'elvis@example.com'])
            ->withViewErrors(['email' => 'The email field must be a valid email address.'])
            ->blade('<x-form::email name="email" value="freddie@example.com" />')
            ->assertSee('value="elvis@example.com"', false);
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" :value="$value" />', ['value' => '"><script>'])
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_hides_the_placeholder_behind_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" label-type="floating" />')
            ->assertSee('fc:focus:placeholder:text-transparent');
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Email</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_typing_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::email name="email" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::email name="email" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_the_envelope_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" />')
            ->assertSee('fc:pr-6', false)
            ->assertSeeInOrder(['aria-hidden="true"', config()->string('form_components.icons.email')], false);
    }

    #[Test]
    public function it_renders_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->withViewErrors([])
            ->blade('<x-form::email name="email" />')
            ->assertDontSee('aria-hidden="true"', false)
            ->assertDontSee('fc:pr-6', false);
    }

    #[Test]
    #[DataProvider('iconPaddings')]
    public function it_makes_room_for_the_icon(string $border, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" border="'.$border.'" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSee($padding, false)
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::email name="email" title="Email" icon="/icons/email.png" />')
            ->assertSee('<img src="/icons/email.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::email name="email" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
    }

    /**
     * Attributes replacing the input's own, with the replaced one.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function replacedAttributes(): iterable
    {
        yield 'type' => ['type="text"', 'type="email"'];
        yield 'placeholder' => ['placeholder="freddie@example.com"', 'placeholder="Email"'];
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
     * Borders, with the padding keeping the value clear of the icon.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function iconPaddings(): iterable
    {
        yield 'bottom' => ['bottom', 'fc:pr-6'];
        yield 'full' => ['full', 'fc:pr-10'];
    }
}
