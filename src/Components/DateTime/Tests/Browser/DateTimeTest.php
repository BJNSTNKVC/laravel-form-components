<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\DateTime\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class DateTimeTest extends TestCase
{
    /**
     * Fields with each label type, border, value, icon and error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::date-time
                name="date_time_column_bottom"
                title="Date and time"
                label-type="column"
                border="bottom"
            />

            <x-form::date-time
                name="date_time_column_rounded_s"
                title="Date and time"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::date-time
                name="date_time_row"
                title="Date and time"
                label-type="row"
            />

            <div
                id="narrow"
                style="width: 360px;"
            >
                <x-form::date-time
                    name="date_time_row_narrow"
                    title="Date and time"
                    label-type="row"
                    border="full"
                />
            </div>

            <x-form::date-time
                name="date_time_floating_bottom"
                title="Date and time"
                label-type="floating"
                border="bottom"
            />

            <x-form::date-time
                name="date_time_floating_squared"
                title="Date and time"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::date-time
                name="date_time_value"
                title="Date and time"
                value="2026-02-15 06:30"
            />

            <x-form::date-time
                name="date_time_icon"
                title="Date and time"
                border="full"
            />

            <x-form::date-time
                name="date_time_error"
                title="Date and time"
                invalidated-title="true"
            />

            <x-form::date-time
                name="date_time_plain_error"
                title="Date and time"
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
            'date_time_error' => 'The date and time field is required.',
            'date_time_plain_error' => 'The date and time field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#date_time_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#date_time_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#date_time_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#date_time_column_bottom-title');
            $input = $this->rect($browser, '#date_time_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#date_time_row-title');
            $input = $this->rect($browser, '#date_time_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_keeps_a_row_field_inside_a_narrow_container(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $input = $this->rect($browser, '#date_time_row_narrow');
            $container = $this->rect($browser, '#narrow');

            $this->assertLessThanOrEqual($container['right'], $input['right']);
        });
    }

    #[Test]
    public function it_starts_with_the_date_and_time_of_the_value(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertInputValue('date_time_value', '2026-02-15T06:30');
        });
    }

    #[Test]
    public function it_takes_a_typed_date_and_time_with_seconds(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_time_column_bottom', '02152026', '{arrow_right}', '103045AM')
                ->assertInputValue('date_time_column_bottom', '2026-02-15T10:30:45');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_date_and_time_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#date_time_floating_bottom-title', 'opacity', '0');

            $browser->keys('#date_time_floating_bottom', '02152026', '{arrow_right}', '103045AM');

            $this->assertStyleSettles($browser, '#date_time_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#date_time_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_opens_the_notch_once_a_date_and_time_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'date_time_floating_squared');

            $browser->keys('#date_time_floating_squared', '02152026', '{arrow_right}', '103045AM')
                ->assertAttribute('#date_time_floating_squared', 'value', '2026-02-15T10:30:45');

            $this->assertRisenTitle($browser, 'date_time_floating_squared');
        });
    }

    #[Test]
    public function it_closes_the_notch_once_the_date_and_time_is_removed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_time_floating_squared', '02152026', '{arrow_right}', '103045AM')
                ->keys('#date_time_floating_squared', '{backspace}')
                ->assertAttribute('#date_time_floating_squared', 'value', '');

            $this->assertRestingTitle($browser, 'date_time_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#date_time_column_rounded_s', 'border-top-width'));
            $this->assertSame('8px', $this->style($browser, '#date_time_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The date and time field is required.');

            $this->assertInvalid($browser, 'date_time_error');
            $this->assertInvalidTitle($browser, 'date_time_error');
            $this->assertSame(
                $this->style($browser, 'label[for="date_time_error"] [role="alert"]', 'color'),
                $this->style($browser, '#date_time_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'date_time_plain_error');
            $this->assertValidTitle($browser, 'date_time_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_a_date_and_time_is_entered_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#date_time_error', '02152026', '{arrow_right}', '103045AM');

            $this->assertInvalid($browser, 'date_time_error');
            $this->assertInvalidTitle($browser, 'date_time_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_date_and_time_is_entered(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#date_time_error', '02152026', '{arrow_right}', '103045AM');

            $this->assertValid($browser, 'date_time_error');
            $this->assertValidTitle($browser, 'date_time_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_date_and_time_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#date_time_error', '02152026', '{arrow_right}', '103045AM')
                ->keys('#date_time_error', '{backspace}');

            $this->assertInvalid($browser, 'date_time_error');
            $this->assertInvalidTitle($browser, 'date_time_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="date_time_icon"] > [aria-hidden="true"]');
            $input = $this->rect($browser, '#date_time_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertSame($input['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#date_time_icon', 'padding-right'));
        });
    }

    #[Test]
    public function it_lets_a_click_on_the_icon_reach_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->scrollIntoView('#date_time_icon');

            $icon = $this->rect($browser, 'label[for="date_time_icon"] > [aria-hidden="true"]');

            $this->assertTrue($browser->script(sprintf(
                'return document.elementFromPoint(%s, %s).id === "date_time_icon";',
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
