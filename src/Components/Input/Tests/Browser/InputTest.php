<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Input\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class InputTest extends TestCase
{
    /**
     * Inputs with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::input
                name="input_column_bottom"
                title="Input"
                label-type="column"
                border="bottom"
                border-radius="squared"
            />

            <x-form::input
                name="input_column_squared"
                title="Input"
                label-type="column"
                border="full"
                border-radius="squared"
            />

            <x-form::input
                name="input_column_rounded_s"
                title="Input"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::input
                name="input_row"
                title="Input"
                label-type="row"
            />

            <x-form::input
                name="input_floating_bottom"
                title="Input"
                label-type="floating"
                border="bottom"
            />

            <x-form::input
                name="input_floating_squared"
                title="Input"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            @php($icon = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" /></svg>')

            <x-form::input
                name="input_icon"
                title="Input"
                border="full"
                :icon="$icon"
            />

            <x-form::input
                name="input_error"
                title="Input"
                invalidated-title="true"
            />

            <x-form::input
                name="input_plain_error"
                title="Input"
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
            'input_error' => 'The input field is required.',
            'input_plain_error' => 'The input field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#input_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#input_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#input_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#input_column_bottom-title');
            $input = $this->rect($browser, '#input_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#input_row-title');
            $input = $this->rect($browser, '#input_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_value_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#input_floating_bottom-title', 'opacity', '0');

            $browser->type('input_floating_bottom', 'Freddie');

            $this->assertStyleSettles($browser, '#input_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#input_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_on_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#input_floating_bottom');

            $this->assertStyleSettles($browser, '#input_floating_bottom-title', 'opacity', '1');
            $this->assertSame('rgba(0, 0, 0, 0)', $browser->script(
                'return getComputedStyle(document.getElementById("input_floating_bottom"), "::placeholder").color;',
            )[0]);
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#input_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#input_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'input_floating_squared');

            $browser->type('input_floating_squared', 'Freddie');

            $this->assertRisenTitle($browser, 'input_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#input_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#input_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The input field is required.');

            $this->assertInvalid($browser, 'input_error');
            $this->assertInvalidTitle($browser, 'input_error');
            $this->assertSame(
                $this->style($browser, 'label[for="input_error"] [role="alert"]', 'color'),
                $this->style($browser, '#input_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#input_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#input_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'input_plain_error');
            $this->assertValidTitle($browser, 'input_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_while_typing_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('input_error', 'Value');

            $this->assertInvalid($browser, 'input_error');
            $this->assertInvalidTitle($browser, 'input_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_value_is_typed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('input_error', 'Value');

            $this->assertValid($browser, 'input_error');
            $this->assertValidTitle($browser, 'input_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_value_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('input_error', 'V')
                ->keys('#input_error', '{backspace}');

            $this->assertInvalid($browser, 'input_error');
            $this->assertInvalidTitle($browser, 'input_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="input_icon"] [aria-hidden="true"]');
            $input = $this->rect($browser, '#input_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertSame($input['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#input_icon', 'padding-right'));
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
