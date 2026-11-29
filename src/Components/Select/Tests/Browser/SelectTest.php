<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Select\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class SelectTest extends TestCase
{
    /**
     * Selects with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::select
                name="select_column_bottom"
                title="Select"
                label-type="column"
                border="bottom"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_column_squared"
                title="Select"
                label-type="column"
                border="full"
                border-radius="squared"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_column_rounded_s"
                title="Select"
                label-type="column"
                border="full"
                border-radius="rounded-s"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_row"
                title="Select"
                label-type="row"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_floating_bottom"
                title="Select"
                label-type="floating"
                border="bottom"
                values="Option A, Option B"
                placeholder="Choose an option"
            />

            <x-form::select
                name="select_floating_squared"
                title="Select"
                label-type="floating"
                border="full"
                border-radius="squared"
                values="Option A, Option B"
                placeholder="Choose an option"
            />

            <x-form::select
                name="select_floating_chosen"
                title="Select"
                label-type="floating"
                border="full"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_native"
                title="Select"
                border="full"
                show-icon="false"
                values="Option A, Option B"
            />

            <x-form::select
                name="select_multiple"
                title="Select"
                border="full"
                values="Option A, Option B, Option C"
                multiple
            />

            <x-form::select
                name="select_error"
                title="Select"
                values="Option A, Option B"
                placeholder="Choose an option"
                invalidated-title="true"
            />

            <x-form::select
                name="select_plain_error"
                title="Select"
                values="Option A, Option B"
                placeholder="Choose an option"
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
            'select_error' => 'The select field is required.',
            'select_plain_error' => 'The select field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_select(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('none', $this->style($browser, '#select_column_bottom', 'appearance'));
            $this->assertSame('0px', $this->style($browser, '#select_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#select_column_bottom', 'border-bottom-width'));
            $this->assertSame('40px', $this->style($browser, '#select_column_bottom', 'height'));
        });
    }

    #[Test]
    public function it_shows_several_options_at_once_when_multiple(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertMissing('label[for="select_multiple"] [aria-hidden="true"]');

            $this->assertSame('88px', $this->style($browser, '#select_multiple', 'height'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_select(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#select_column_bottom-title');
            $select = $this->rect($browser, '#select_column_bottom');

            $this->assertLessThanOrEqual($select['top'], $title['bottom']);
            $this->assertSame($select['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_select(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#select_row-title');
            $select = $this->rect($browser, '#select_row');

            $this->assertLessThanOrEqual($select['left'], $title['right']);
            $this->assertSame($select['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_an_option_is_chosen(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#select_floating_bottom-title', 'opacity', '0');

            $browser->select('select_floating_bottom', 'option-b');

            $this->assertStyleSettles($browser, '#select_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#select_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_lowers_the_floating_title_once_the_placeholder_is_chosen_again(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->select('select_floating_bottom', 'option-b')
                ->select('select_floating_bottom', '');

            $this->assertStyleSettles($browser, '#select_floating_bottom-title', 'opacity', '0');
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#select_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#select_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'select_floating_squared');

            $browser->select('select_floating_squared', 'option-a');

            $this->assertRisenTitle($browser, 'select_floating_squared');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_of_a_select_without_a_placeholder(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRisenTitle($browser, 'select_floating_chosen');
            $this->assertStyleSettles($browser, '#select_floating_chosen-title', 'opacity', '1');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#select_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#select_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_select(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The select field is required.');

            $this->assertInvalid($browser, 'select_error');
            $this->assertInvalidTitle($browser, 'select_error');
            $this->assertSame(
                $this->style($browser, 'label[for="select_error"] [role="alert"]', 'color'),
                $this->style($browser, '#select_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#select_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#select_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'select_plain_error');
            $this->assertValidTitle($browser, 'select_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_an_option_is_chosen_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#select_error', '{arrow_down}');

            $this->assertInvalid($browser, 'select_error');
            $this->assertInvalidTitle($browser, 'select_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_an_option_is_chosen(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#select_error', '{arrow_down}');

            $this->assertValid($browser, 'select_error');
            $this->assertValidTitle($browser, 'select_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_placeholder_is_chosen(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#select_error', '{arrow_down}')
                ->keys('#select_error', '{arrow_up}');

            $this->assertInvalid($browser, 'select_error');
            $this->assertInvalidTitle($browser, 'select_error');
        });
    }

    #[Test]
    public function it_places_the_arrow_at_the_end_of_the_select(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="select_column_squared"] [aria-hidden="true"]');
            $select = $this->rect($browser, '#select_column_squared');

            $this->assertSame($select['right'], $icon['right']);
            $this->assertSame($select['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#select_column_squared', 'padding-right'));
        });
    }

    #[Test]
    public function it_shows_the_browser_arrow_when_the_icon_is_switched_off(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertMissing('label[for="select_native"] [aria-hidden="true"]');

            $this->assertNotSame('none', $this->style($browser, '#select_native', 'appearance'));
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
