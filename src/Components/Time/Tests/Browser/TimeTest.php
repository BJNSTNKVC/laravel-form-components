<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Time\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class TimeTest extends TestCase
{
    /**
     * Times with each label type and border, a value, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::time
                name="time_column_bottom"
                title="Time"
                label-type="column"
                border="bottom"
            />

            <x-form::time
                name="time_column_rounded_s"
                title="Time"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::time
                name="time_row"
                title="Time"
                label-type="row"
            />

            <x-form::time
                name="time_floating_bottom"
                title="Time"
                label-type="floating"
                border="bottom"
            />

            <x-form::time
                name="time_floating_squared"
                title="Time"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::time
                name="time_value"
                title="Time"
                value="2026-02-15 06:30"
            />

            <x-form::time
                name="time_icon"
                title="Time"
                border="full"
            />

            <x-form::time
                name="time_error"
                title="Time"
                invalidated-title="true"
            />

            <x-form::time
                name="time_plain_error"
                title="Time"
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
            'time_error' => 'The time field is required.',
            'time_plain_error' => 'The time field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#time_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#time_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#time_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#time_column_bottom-title');
            $input = $this->rect($browser, '#time_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#time_row-title');
            $input = $this->rect($browser, '#time_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_starts_with_the_time_of_the_value(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertInputValue('time_value', '06:30:00');
        });
    }

    #[Test]
    public function it_takes_a_typed_time_with_seconds(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#time_column_bottom', '103045AM')
                ->assertInputValue('time_column_bottom', '10:30:45');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_time_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#time_floating_bottom-title', 'opacity', '0');

            $browser->keys('#time_floating_bottom', '103045AM');

            $this->assertStyleSettles($browser, '#time_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#time_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_opens_the_notch_once_a_time_is_entered(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'time_floating_squared');

            $browser->keys('#time_floating_squared', '103045AM')
                ->assertAttribute('#time_floating_squared', 'value', '10:30:45');

            $this->assertRisenTitle($browser, 'time_floating_squared');
        });
    }

    #[Test]
    public function it_closes_the_notch_once_the_time_is_removed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#time_floating_squared', '103045AM')
                ->keys('#time_floating_squared', '{backspace}')
                ->assertAttribute('#time_floating_squared', 'value', '');

            $this->assertRestingTitle($browser, 'time_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#time_column_rounded_s', 'border-top-width'));
            $this->assertSame('8px', $this->style($browser, '#time_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The time field is required.');

            $this->assertInvalid($browser, 'time_error');
            $this->assertInvalidTitle($browser, 'time_error');
            $this->assertSame(
                $this->style($browser, 'label[for="time_error"] [role="alert"]', 'color'),
                $this->style($browser, '#time_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'time_plain_error');
            $this->assertValidTitle($browser, 'time_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_a_time_is_entered_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#time_error', '103045AM');

            $this->assertInvalid($browser, 'time_error');
            $this->assertInvalidTitle($browser, 'time_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_time_is_entered(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#time_error', '103045AM');

            $this->assertValid($browser, 'time_error');
            $this->assertValidTitle($browser, 'time_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_time_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#time_error', '103045AM')
                ->keys('#time_error', '{backspace}');

            $this->assertInvalid($browser, 'time_error');
            $this->assertInvalidTitle($browser, 'time_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="time_icon"] > [aria-hidden="true"]');
            $input = $this->rect($browser, '#time_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertSame($input['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#time_icon', 'padding-right'));
        });
    }

    #[Test]
    public function it_lets_a_click_on_the_icon_reach_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->scrollIntoView('#time_icon');

            $icon = $this->rect($browser, 'label[for="time_icon"] > [aria-hidden="true"]');

            $this->assertTrue($browser->script(sprintf(
                'return document.elementFromPoint(%s, %s).id === "time_icon";',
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
