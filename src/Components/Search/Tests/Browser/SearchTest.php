<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Search\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class SearchTest extends TestCase
{
    /**
     * Selector of the button that clears the search.
     */
    private const string CLEAR = 'label[for="search_column_bottom"] [x-ref="clear"]';

    /**
     * Searches with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::search
                name="search_column_bottom"
                title="Search"
                label-type="column"
                border="bottom"
                border-radius="squared"
            />

            <x-form::search
                name="search_column_squared"
                title="Search"
                label-type="column"
                border="full"
                border-radius="squared"
            />

            <x-form::search
                name="search_column_rounded_s"
                title="Search"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::search
                name="search_row"
                title="Search"
                label-type="row"
            />

            <x-form::search
                name="search_floating_bottom"
                title="Search"
                label-type="floating"
                border="bottom"
            />

            <x-form::search
                name="search_floating_squared"
                title="Search"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::search
                name="search_icon"
                title="Search"
                border="full"
            />

            <x-form::search
                name="search_error"
                title="Search"
                invalidated-title="true"
            />

            <x-form::search
                name="search_plain_error"
                title="Search"
            />
            BLADE;
    }

    /**
     * Validation errors shown on the page.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function errors(): array
    {
        return [
            'search_error' => 'The search field is required.',
            'search_plain_error' => 'The search field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#search_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#search_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#search_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#search_column_bottom-title');
            $input = $this->rect($browser, '#search_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#search_row-title');
            $input = $this->rect($browser, '#search_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_value_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#search_floating_bottom-title', 'opacity', '0');

            $browser->type('search_floating_bottom', 'Query');

            $this->assertStyleSettles($browser, '#search_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#search_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_on_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#search_floating_bottom');

            $this->assertStyleSettles($browser, '#search_floating_bottom-title', 'opacity', '1');
            $this->assertSame('rgba(0, 0, 0, 0)', $browser->script(
                'return getComputedStyle(document.getElementById("search_floating_bottom"), "::placeholder").color;',
            )[0]);
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#search_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#search_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'search_floating_squared');

            $browser->type('search_floating_squared', 'Query');

            $this->assertRisenTitle($browser, 'search_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#search_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#search_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The search field is required.');

            $this->assertInvalid($browser, 'search_error');
            $this->assertInvalidTitle($browser, 'search_error');
            $this->assertSame(
                $this->style($browser, 'label[for="search_error"] [role="alert"]', 'color'),
                $this->style($browser, '#search_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#search_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#search_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'search_plain_error');
            $this->assertValidTitle($browser, 'search_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_while_typing_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('search_error', 'Query');

            $this->assertInvalid($browser, 'search_error');
            $this->assertInvalidTitle($browser, 'search_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_search_is_typed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('search_error', 'Query');

            $this->assertValid($browser, 'search_error');
            $this->assertValidTitle($browser, 'search_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_search_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_error', 'Q')
                ->keys('#search_error', '{backspace}');

            $this->assertInvalid($browser, 'search_error');
            $this->assertInvalidTitle($browser, 'search_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_search_is_cleared(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_error', 'Query')
                ->click('label[for="search_error"] [x-ref="clear"]');

            $this->assertInvalid($browser, 'search_error');
            $this->assertInvalidTitle($browser, 'search_error');
        });
    }

    #[Test]
    public function it_hides_the_clear_button_while_empty(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertMissing(self::CLEAR);
        });
    }

    #[Test]
    public function it_shows_the_clear_button_once_a_value_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_column_bottom', 'Query')
                ->assertVisible(self::CLEAR);
        });
    }

    #[Test]
    public function it_hides_the_clear_button_once_the_value_is_removed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_column_bottom', 'Q')
                ->keys('#search_column_bottom', '{backspace}')
                ->assertMissing(self::CLEAR);
        });
    }

    #[Test]
    public function it_clears_the_search_with_the_clear_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_column_bottom', 'Query')
                ->click(self::CLEAR)
                ->assertInputValue('search_column_bottom', '')
                ->assertMissing(self::CLEAR);
        });
    }

    #[Test]
    public function it_returns_focus_to_the_search_once_cleared(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_column_bottom', 'Query')
                ->click(self::CLEAR);

            $this->assertFocused($browser, '#search_column_bottom');
        });
    }

    #[Test]
    public function it_clears_the_search_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('search_column_bottom', 'Query')
                ->keys('#search_column_bottom', '{tab}', '{enter}')
                ->assertInputValue('search_column_bottom', '');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('search_icon', 'Query');

            $icon = $this->rect($browser, 'label[for="search_icon"] [aria-hidden="true"]');
            $clear = $this->rect($browser, 'label[for="search_icon"] [x-ref="clear"]');
            $input = $this->rect($browser, '#search_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertLessThanOrEqual($icon['left'], $clear['right']);
            $this->assertSame('70px', $this->style($browser, '#search_icon', 'padding-right'));
        });
    }

    /**
     * Bounding box of an element on the page.
     *
     * @return array{top: float|int, right: float|int, bottom: float|int, left: float|int}
     */
    private function rect(Browser $browser, string $selector): array
    {
        $rect = $browser->script(sprintf(
            'const rect = document.querySelector(%s).getBoundingClientRect(); return {top: rect.top, right: rect.right, bottom: rect.bottom, left: rect.left};',
            json_encode($selector),
        ))[0];

        $this->assertIsArray($rect);

        /** @var array{top: float|int, right: float|int, bottom: float|int, left: float|int} $rect */
        return $rect;
    }
}
