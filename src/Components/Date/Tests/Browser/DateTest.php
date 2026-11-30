<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Date\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class DateTest extends TestCase
{
    /**
     * Dates with each label type and border, a value, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::date
                name="date_column_bottom"
                title="Date"
                label-type="column"
                border="bottom"
            />

            <x-form::date
                name="date_column_rounded_s"
                title="Date"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::date
                name="date_row"
                title="Date"
                label-type="row"
            />

            <x-form::date
                name="date_floating_bottom"
                title="Date"
                label-type="floating"
                border="bottom"
            />

            <x-form::date
                name="date_floating_squared"
                title="Date"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::date
                name="date_value"
                title="Date"
                value="2026-02-15 18:30:00"
            />

            <x-form::date
                name="date_icon"
                title="Date"
                border="full"
            />

            <x-form::date
                name="date_error"
                title="Date"
                invalidated-title="true"
            />

            <x-form::date
                name="date_plain_error"
                title="Date"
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
            'date_error' => 'The date field is required.',
            'date_plain_error' => 'The date field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#date_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#date_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#date_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#date_column_bottom-title');
            $input = $this->rect($browser, '#date_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#date_row-title');
            $input = $this->rect($browser, '#date_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_starts_with_the_date_of_the_value(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertInputValue('date_value', '2026-02-15');
        });
    }

    #[Test]
    public function it_takes_a_typed_date(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_column_bottom', '02152026')
                ->assertInputValue('date_column_bottom', '2026-02-15');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_date_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#date_floating_bottom-title', 'opacity', '0');

            $browser->keys('#date_floating_bottom', '02152026');

            $this->assertStyleSettles($browser, '#date_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#date_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_opens_the_notch_once_a_date_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'date_floating_squared');

            $browser->keys('#date_floating_squared', '02152026')
                ->assertAttribute('#date_floating_squared', 'value', '2026-02-15');

            $this->assertRisenTitle($browser, 'date_floating_squared');
        });
    }

    #[Test]
    public function it_closes_the_notch_once_the_date_is_removed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_floating_squared', '02152026')
                ->keys('#date_floating_squared', '{backspace}')
                ->assertAttribute('#date_floating_squared', 'value', '');

            $this->assertRestingTitle($browser, 'date_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#date_column_rounded_s', 'border-top-width'));
            $this->assertSame('8px', $this->style($browser, '#date_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The date field is required.');

            $this->assertInvalid($browser, 'date_error');
            $this->assertInvalidTitle($browser, 'date_error');
            $this->assertSame(
                $this->style($browser, 'label[for="date_error"] [role="alert"]', 'color'),
                $this->style($browser, '#date_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'date_plain_error');
            $this->assertValidTitle($browser, 'date_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_a_date_is_entered_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#date_error', '02152026');

            $this->assertInvalid($browser, 'date_error');
            $this->assertInvalidTitle($browser, 'date_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_date_is_entered(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#date_error', '02152026');

            $this->assertValid($browser, 'date_error');
            $this->assertValidTitle($browser, 'date_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_date_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_error', '02152026')
                ->keys('#date_error', '{backspace}');

            $this->assertInvalid($browser, 'date_error');
            $this->assertInvalidTitle($browser, 'date_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="date_icon"] > [aria-hidden="true"]');
            $input = $this->rect($browser, '#date_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertSame($input['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#date_icon', 'padding-right'));
        });
    }

    #[Test]
    public function it_lets_a_click_on_the_icon_reach_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->scrollIntoView('#date_icon');

            $icon = $this->rect($browser, 'label[for="date_icon"] > [aria-hidden="true"]');

            $this->assertTrue($browser->script(sprintf(
                'return document.elementFromPoint(%s, %s).id === "date_icon";',
                ($icon['left'] + $icon['right']) / 2,
                ($icon['top'] + $icon['bottom']) / 2,
            ))[0]);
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
