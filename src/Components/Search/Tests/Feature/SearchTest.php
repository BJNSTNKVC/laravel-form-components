<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Search\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SearchTest extends TestCase
{
    #[Test]
    public function it_renders_a_search_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSee('<label', false)
            ->assertSee('for="query"', false)
            ->assertSee('type="search"', false)
            ->assertSee('id="query"', false)
            ->assertSee('name="query"', false);
    }

    #[Test]
    public function it_hides_the_browser_clear_button(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSee('fc:[&amp;::-webkit-search-cancel-button]:hidden', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['query' => 'The query field is required.'])
            ->blade('<x-form::search name="query" />')
            ->assertSee('x-data="form_search"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" class="site-search" autocomplete="off" wire:model.live="query" required />')
            ->assertSee('site-search"', false)
            ->assertSee('autocomplete="off"', false)
            ->assertSee('wire:model.live="query"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    #[DataProvider('replacedAttributes')]
    public function it_lets_attributes_replace_its_own(string $attribute, string $default): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" '.$attribute.' />')
            ->assertSee($attribute, false)
            ->assertDontSee($default, false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['query' => 'The query field is required.'])
            ->blade('<x-form::search name="query" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="query"'], false)
            ->assertSeeInOrder(['id="query-error"', 'The query field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::search name="query" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
    }

    #[Test]
    public function it_shows_the_title_as_its_placeholder(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Search the site" />')
            ->assertSee('placeholder="Search the site"', false)
            ->assertSeeInOrder(['id="query-title"', 'Search the site'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :title="$title" />', ['title' => '<b>Search</b>'])
            ->assertSee('&lt;b&gt;Search&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :title="$title" />', ['title' => new HtmlString('<b>Search</b>')])
            ->assertSee('<b>Search</b>', false)
            ->assertSee('placeholder="Search"', false);
    }

    #[Test]
    public function it_fills_in_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" value="laravel" />')
            ->assertSee('value="laravel"', false);
    }

    #[Test]
    public function it_fills_in_old_input(): void
    {
        $this->withOldInput(['query' => 'livewire'])
            ->withViewErrors(['query' => 'The query field must be at least 3 characters.'])
            ->blade('<x-form::search name="query" value="laravel" />')
            ->assertSee('value="livewire"', false);
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :value="$value" />', ['value' => '"><script>'])
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_hides_the_placeholder_behind_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" label-type="floating" />')
            ->assertSee('fc:focus:placeholder:text-transparent');
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Query</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_typing_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_the_clear_button_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSeeInOrder(['x-ref="input"', 'x-ref="clear"'], false);
    }

    #[Test]
    public function it_hides_the_clear_button_until_typing(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::search name="query" />');

        $this->assertMatchesRegularExpression('/x-ref="clear"\s+hidden/', $view);
    }

    #[Test]
    public function it_names_the_clear_button(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSeeInOrder([
                'type="button"',
                'aria-label="Clear search"',
                'aria-controls="query"',
                'x-ref="clear"',
            ], false);
    }

    #[Test]
    public function it_translates_the_clear_button_name(): void
    {
        $this->translate('de', ['search.clear' => 'Suche leeren']);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSee('aria-label="Suche leeren"', false);
    }

    #[Test]
    #[DataProvider('hiddenClearButtons')]
    public function it_leaves_out_the_clear_button_when_switched_off(string $attributes, bool $config): void
    {
        config(['form_components.search_clearing' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" '.$attributes.' />')
            ->assertDontSee('x-ref="clear"', false);
    }

    #[Test]
    public function it_renders_the_clear_button_when_switched_on(): void
    {
        config(['form_components.search_clearing' => false]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" search-clearing="true" />')
            ->assertSee('x-ref="clear"', false);
    }

    #[Test]
    public function it_renders_an_image_clear_icon(): void
    {
        config(['form_components.icons.search.clear' => '/icons/clear.png']);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSee('<img src="/icons/clear.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_clear_icon_file(): void
    {
        config([
            'form_components.image_formats' => ['.png'],
            'form_components.icons.search.clear' => $this->iconFile(),
        ]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSee($this->iconMarkup(), false);
    }

    #[Test]
    public function it_renders_the_magnifier_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertSeeInOrder(['aria-hidden="true"', config()->string('form_components.icons.search.icon')], false);
    }

    #[Test]
    public function it_renders_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons.search.icon' => '']);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" />')
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_a_given_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false)
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" title="Query" icon="/icons/query.png" />')
            ->assertSee('<img src="/icons/query.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::search name="query" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
    }

    #[Test]
    #[DataProvider('paddings')]
    public function it_makes_room_for_the_icon_and_clear_button(string $attributes, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::search name="query" '.$attributes.' />')
            ->assertSee($padding, false);
    }

    #[Test]
    public function it_leaves_no_room_without_an_icon_or_clear_button(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::search name="query" show-icon="false" search-clearing="false" />');

        $this->assertDoesNotMatchRegularExpression('/fc:pr-/', $view);
    }

    /**
     * Attributes replacing the input's own, with the replaced one.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function replacedAttributes(): iterable
    {
        yield 'type' => ['type="text"', 'type="search"'];
        yield 'placeholder' => ['placeholder="Search posts"', 'placeholder="Query"'];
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
     * Ways of leaving out the clear button.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function hiddenClearButtons(): iterable
    {
        yield 'attribute' => ['search-clearing="false"', true];
        yield 'bound' => [':search-clearing="false"', true];
        yield 'config' => ['', false];
    }

    /**
     * Icons, clear buttons and borders, with the padding keeping the value clear.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function paddings(): iterable
    {
        yield 'icon and clear button, bottom' => ['border="bottom"', 'fc:pr-12'];
        yield 'icon and clear button, full' => ['border="full"', 'fc:pr-[70px]'];
        yield 'icon only, bottom' => ['border="bottom" search-clearing="false"', 'fc:pr-6'];
        yield 'icon only, full' => ['border="full" search-clearing="false"', 'fc:pr-10'];
        yield 'clear button only, bottom' => ['border="bottom" show-icon="false"', 'fc:pr-6'];
        yield 'clear button only, full' => ['border="full" show-icon="false"', 'fc:pr-10'];
    }
}
