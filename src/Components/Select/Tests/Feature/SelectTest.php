<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Select\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SelectTest extends TestCase
{
    #[Test]
    public function it_renders_a_select(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" />')
            ->assertSee('<label', false)
            ->assertSee('for="country"', false)
            ->assertSee('<select', false)
            ->assertSee('id="country"', false)
            ->assertSee('name="country"', false)
            ->assertSeeInOrder(['<option', 'value="italy"', 'Italy', '</option>'], false)
            ->assertSeeInOrder(['<option', 'value="spain"', 'Spain', '</option>'], false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['country' => 'The country field is required.'])
            ->blade('<x-form::select name="country" values="Italy, Spain" />')
            ->assertSee('x-data="form_select"', false)
            ->assertSee('x-ref="select"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_select(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" class="home-country" wire:model="country" required />')
            ->assertSee('home-country"', false)
            ->assertSee('wire:model="country"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    public function it_renders_a_single_select_one_line_high(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" />')
            ->assertSee('fc:h-10')
            ->assertDontSee('fc:h-[88px]');
    }

    #[Test]
    public function it_renders_a_taller_select_without_an_icon_when_multiple(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" multiple />')
            ->assertSee('fc:h-[88px]')
            ->assertSee('multiple="multiple"', false)
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_submits_every_chosen_option_when_multiple(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="countries" values="Italy, Spain" multiple />')
            ->assertSee('name="countries[]"', false)
            ->assertSee('id="countries"', false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['country' => 'The country field is required.'])
            ->blade('<x-form::select name="country" values="Italy, Spain" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="country"'], false)
            ->assertSeeInOrder(['id="country-error"', 'The country field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::select name="country" values="Italy, Spain" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
    }

    #[Test]
    public function it_shows_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Where you live" />')
            ->assertSeeInOrder(['id="country-title"', 'Where you live'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :title="$title" />', ['title' => '<b>Country</b>'])
            ->assertSee('&lt;b&gt;Country&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :title="$title" />', ['title' => new HtmlString('<b>Country</b>')])
            ->assertSee('<b>Country</b>', false);
    }

    #[Test]
    public function it_renders_no_options_without_values(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" />')
            ->assertSee('<select', false)
            ->assertDontSee('<option', false);
    }

    #[Test]
    public function it_renders_options_with_values_written_out(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="it: Italy, es: Spain" />')
            ->assertSeeInOrder(['value="it"', 'Italy', 'value="es"', 'Spain'], false);
    }

    #[Test]
    public function it_renders_options_from_an_array(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :values="$values" />', ['values' => ['it' => 'Italy', 'es' => 'Spain']])
            ->assertSeeInOrder(['value="it"', 'Italy', 'value="es"', 'Spain'], false);
    }

    #[Test]
    public function it_escapes_the_options(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :values="$values" />', ['values' => ['"><script>' => '</option><script>']])
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false)
            ->assertSee('&lt;/option&gt;&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }

    #[Test]
    public function it_renders_options_from_a_model(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="user" :model="$users" model-key="id" model-value="first_name" />', ['users' => $this->users()])
            ->assertSeeInOrder(['value="1"', 'John', 'value="2"', 'Jane'], false);
    }

    #[Test]
    public function it_adds_model_data_to_the_options(): void
    {
        $this->withViewErrors([])
            ->blade(
                '<x-form::select name="user" :model="$users" model-value="first_name" js-data-key="last-name" js-data-value="last_name" />',
                ['users' => $this->users()],
            )
            ->assertSeeInOrder(['value="1"', 'data-last-name="Van Doe"', 'John'], false)
            ->assertSeeInOrder(['value="2"', 'data-last-name="Does"', 'Jane'], false);
    }

    #[Test]
    public function it_adds_no_data_to_the_options_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="user" :model="$users" model-value="first_name" />', ['users' => $this->users()])
            ->assertDontSee('data-', false);
    }

    #[Test]
    public function it_renders_no_placeholder_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" />')
            ->assertDontSee('value=""', false);
    }

    #[Test]
    public function it_renders_a_placeholder_first(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" placeholder="Choose a country" />')
            ->assertSeeInOrder(['<option value="">', 'Choose a country', '</option>', 'value="italy"'], false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_hides_a_floating_title_while_the_placeholder_is_chosen(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Country" values="Italy, Spain" label-type="floating" />')
            ->assertSee("fc:peer-has-[option[value='']:checked]:opacity-0", false)
            ->assertSee('fc:-top-2');
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Country" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Country" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Country" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Country</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" title="Country" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_choosing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_choosing_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::select name="country" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_choosing_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_its_arrow_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" />')
            ->assertSeeInOrder(['aria-hidden="true"', '<svg'], false)
            ->assertSee('fc:appearance-none');
    }

    #[Test]
    public function it_renders_a_given_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_shows_the_browser_arrow_when_the_icon_is_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" show-icon="false" />')
            ->assertDontSee('<svg', false)
            ->assertDontSee('aria-hidden="true"', false)
            ->assertDontSee('fc:appearance-none');
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" icon="/icons/country.png" />')
            ->assertSee('<img src="/icons/country.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::select name="country" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
    }

    #[Test]
    #[DataProvider('paddings')]
    public function it_makes_room_for_the_icon(string $border, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::select name="country" border="'.$border.'" />')
            ->assertSee($padding, false);
    }

    #[Test]
    public function it_leaves_no_room_without_an_icon(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::select name="country" show-icon="false" />');

        $this->assertDoesNotMatchRegularExpression('/fc:pr-/', $view);
    }

    #[Test]
    public function it_chooses_the_option_named_by_the_default(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::select name="country" values="it: Italy, es: Spain" default="Spain" />');

        $this->assertSame(1, preg_match_all('/\sselected\s/', $view));
        $this->assertMatchesRegularExpression('/value="es"\s+selected\s/', $view);
    }

    #[Test]
    public function it_chooses_old_input_over_the_default(): void
    {
        $view = (string) $this->withOldInput(['country' => 'italy'])
            ->withViewErrors([])
            ->blade('<x-form::select name="country" values="Italy, Spain" default="Spain" />');

        $this->assertSame(1, preg_match_all('/\sselected\s/', $view));
        $this->assertMatchesRegularExpression('/value="italy"\s+selected\s/', $view);
    }

    #[Test]
    public function it_chooses_every_option_of_old_input_when_multiple(): void
    {
        $view = (string) $this->withOldInput(['countries' => ['it', 'pt']])
            ->withViewErrors([])
            ->blade('<x-form::select name="countries" values="it: Italy, es: Spain, pt: Portugal" multiple />');

        $this->assertSame(2, preg_match_all('/\sselected\s/', $view));
        $this->assertMatchesRegularExpression('/value="it"\s+selected\s/', $view);
        $this->assertMatchesRegularExpression('/value="pt"\s+selected\s/', $view);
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
     * Users standing in for model records.
     *
     * @return list<object{id: int, first_name: string, last_name: string}>
     */
    private function users(): array
    {
        return [
            (object) ['id' => 1, 'first_name' => 'John', 'last_name' => 'Van Doe'],
            (object) ['id' => 2, 'first_name' => 'Jane', 'last_name' => 'Does'],
        ];
    }
}
