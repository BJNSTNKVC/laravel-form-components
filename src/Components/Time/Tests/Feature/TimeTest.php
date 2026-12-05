<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Time\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TimeTest extends TestCase
{
    #[Test]
    public function it_renders_a_time_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('<label', false)
            ->assertSee('for="alarm"', false)
            ->assertSee('type="time"', false)
            ->assertSee('id="alarm"', false)
            ->assertSee('name="alarm"', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['alarm' => 'The alarm field is required.'])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('x-data="form_time"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" class="wake" min="05:00" max="09:00" wire:model="alarm" required />')
            ->assertSee('wake"', false)
            ->assertSee('min="05:00"', false)
            ->assertSee('max="09:00"', false)
            ->assertSee('wire:model="alarm"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    public function it_takes_seconds_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('step="1"', false);
    }

    #[Test]
    public function it_keeps_a_given_step(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::time name="alarm" step="900" />');

        $this->assertStringContainsString('step="900"', $view);
        $this->assertStringNotContainsString('step="1"', $view);
    }

    #[Test]
    public function it_hides_the_native_picker_indicator(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('fc:[&amp;::-webkit-calendar-picker-indicator]:opacity-0', false)
            ->assertSee('fc:[&amp;::-webkit-inner-spin-button]:opacity-0', false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['alarm' => 'The alarm field is required.'])
            ->blade('<x-form::time name="alarm" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="alarm"'], false)
            ->assertSeeInOrder(['type="time"', 'aria-invalid="true"', 'aria-describedby="alarm-error"'], false)
            ->assertSeeInOrder(['id="alarm-error"', 'The alarm field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::time name="alarm" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
        $this->assertStringNotContainsString('aria-invalid', $view);
    }

    #[Test]
    public function it_shows_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" title="Wake-up time" />')
            ->assertSee('aria-labelledby="alarm-title"', false)
            ->assertSeeInOrder(['id="alarm-title"', 'Wake-up time'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" :title="$title" />', ['title' => '<b>Alarm</b>'])
            ->assertSee('&lt;b&gt;Alarm&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" :title="$title" />', ['title' => new HtmlString('<b>Alarm</b>')])
            ->assertSee('<b>Alarm</b>', false);
    }

    #[Test]
    public function it_fills_in_the_time_of_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" value="2026-02-15 06:30" />')
            ->assertSee('value="06:30:00"', false);
    }

    #[Test]
    public function it_fills_in_the_time_of_a_bound_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" :value="$value" />', ['value' => now()->setTime(6, 30, 15)])
            ->assertSee('value="06:30:15"', false);
    }

    #[Test]
    public function it_fills_in_old_input(): void
    {
        $this->withOldInput(['alarm' => '04:15'])
            ->withViewErrors(['alarm' => 'The alarm field must be a time after 05:00.'])
            ->blade('<x-form::time name="alarm" value="06:30" />')
            ->assertSee('value="04:15"', false);
    }

    #[Test]
    public function it_escapes_old_input(): void
    {
        $this->withOldInput(['alarm' => '"><script>'])
            ->withViewErrors(['alarm' => 'The alarm field must match the format H:i.'])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_reveals_a_floating_title_once_a_time_is_set(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" label-type="floating" />')
            ->assertSee("fc:-top-2 fc:opacity-100 fc:peer-[[value='']]:top-2.5 fc:peer-[[value='']]:opacity-0", false);
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    #[DataProvider('pickerPositions')]
    public function it_keeps_the_native_picker_under_the_icon(string $border, string $position): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" border="'.$border.'" />')
            ->assertSee($position, false);
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" title="Alarm" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Alarm</span>', '</legend>'], false)
            ->assertSee("fc:peer-[[value='']]:*:max-w-[0.01px]", false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_once_a_time_is_set_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_once_a_time_is_set_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_once_a_time_is_set_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_shows_the_clock_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" />')
            ->assertSee(config()->string('form_components.icons.time'), false)
            ->assertSee('fc:pr-6', false);
    }

    #[Test]
    #[DataProvider('iconPaddings')]
    public function it_makes_room_for_the_icon(string $border, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" border="'.$border.'" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSee($padding, false)
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false)
            ->assertDontSee('fc:pr-6', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" icon="/icons/clock.png" />')
            ->assertSee('<img src="/icons/clock.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::time name="alarm" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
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
     * Borders, with the class placing the native picker.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function pickerPositions(): iterable
    {
        yield 'bottom' => ['bottom', 'fc:[&amp;::-webkit-calendar-picker-indicator]:right-0'];
        yield 'full' => ['full', 'fc:[&amp;::-webkit-calendar-picker-indicator]:right-4'];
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
     * Ways of making errors disappear once a time is set.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function interactiveSwitches(): iterable
    {
        yield 'attribute' => ['interactive="true"', false];
        yield 'config' => ['', true];
    }

    /**
     * Borders, with the padding keeping the time clear of the icon.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function iconPaddings(): iterable
    {
        yield 'bottom' => ['bottom', 'fc:pr-6'];
        yield 'full' => ['full', 'fc:pr-10'];
    }
}
