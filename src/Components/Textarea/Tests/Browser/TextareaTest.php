<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Textarea\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TextareaTest extends TestCase
{
    /**
     * Textareas with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::textarea
                name="textarea_column_bottom"
                title="Textarea"
                label-type="column"
                border="bottom"
                border-radius="squared"
            />

            <x-form::textarea
                name="textarea_column_squared"
                title="Textarea"
                label-type="column"
                border="full"
                border-radius="squared"
            />

            <x-form::textarea
                name="textarea_column_rounded_s"
                title="Textarea"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::textarea
                name="textarea_row"
                title="Textarea"
                label-type="row"
            />

            <x-form::textarea
                name="textarea_floating_bottom"
                title="Textarea"
                label-type="floating"
                border="bottom"
            />

            <x-form::textarea
                name="textarea_floating_squared"
                title="Textarea"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            @php($icon = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" /></svg>')

            <x-form::textarea
                name="textarea_icon"
                title="Textarea"
                border="full"
                :icon="$icon"
            />

            <x-form::textarea
                name="textarea_filled"
                title="Textarea"
                auto-expand="true"
                :value="implode(PHP_EOL, ['One', 'Two', 'Three', 'Four', 'Five', 'Six'])"
            />

            <x-form::textarea
                name="textarea_error"
                title="Textarea"
                invalidated-title="true"
            />

            <x-form::textarea
                name="textarea_plain_error"
                title="Textarea"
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
            'textarea_error' => 'The textarea field is required.',
            'textarea_plain_error' => 'The textarea field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_textarea(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('none', $this->style($browser, '#textarea_column_bottom', 'resize'));
            $this->assertSame('0px', $this->style($browser, '#textarea_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#textarea_column_bottom', 'border-bottom-width'));
            $this->assertGreaterThanOrEqual(40, $this->height($browser, 'textarea_column_bottom'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_textarea(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#textarea_column_bottom-title');
            $textarea = $this->rect($browser, '#textarea_column_bottom');

            $this->assertLessThanOrEqual($textarea['top'], $title['bottom']);
            $this->assertSame($textarea['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_textarea(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#textarea_row-title');
            $textarea = $this->rect($browser, '#textarea_row');

            $this->assertLessThanOrEqual($textarea['left'], $title['right']);
            $this->assertSame($textarea['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_text_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#textarea_floating_bottom-title', 'opacity', '0');

            $browser->type('textarea_floating_bottom', 'Text');

            $this->assertStyleSettles($browser, '#textarea_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#textarea_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_on_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#textarea_floating_bottom');

            $this->assertStyleSettles($browser, '#textarea_floating_bottom-title', 'opacity', '1');
            $this->assertSame('rgba(0, 0, 0, 0)', $browser->script(
                'return getComputedStyle(document.getElementById("textarea_floating_bottom"), "::placeholder").color;',
            )[0]);
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#textarea_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#textarea_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'textarea_floating_squared');

            $browser->type('textarea_floating_squared', 'Text');

            $this->assertRisenTitle($browser, 'textarea_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#textarea_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#textarea_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_textarea(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The textarea field is required.');

            $this->assertInvalid($browser, 'textarea_error');
            $this->assertInvalidTitle($browser, 'textarea_error');
            $this->assertSame(
                $this->style($browser, 'label[for="textarea_error"] [role="alert"]', 'color'),
                $this->style($browser, '#textarea_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#textarea_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#textarea_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'textarea_plain_error');
            $this->assertValidTitle($browser, 'textarea_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_while_typing_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('textarea_error', 'Text');

            $this->assertInvalid($browser, 'textarea_error');
            $this->assertInvalidTitle($browser, 'textarea_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_text_is_typed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('textarea_error', 'Text');

            $this->assertValid($browser, 'textarea_error');
            $this->assertValidTitle($browser, 'textarea_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_text_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('textarea_error', 'T')
                ->keys('#textarea_error', '{backspace}');

            $this->assertInvalid($browser, 'textarea_error');
            $this->assertInvalidTitle($browser, 'textarea_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_textarea(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="textarea_icon"] [aria-hidden="true"]');
            $textarea = $this->rect($browser, '#textarea_icon');

            $this->assertSame($textarea['right'], $icon['right']);
            $this->assertSame($textarea['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#textarea_icon', 'padding-right'));
        });
    }

    #[Test]
    public function it_keeps_its_height_when_not_auto_expanding(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $height = $this->height($browser, 'textarea_column_bottom');

            $browser->type('textarea_column_bottom', $this->lines());

            $this->assertSame($height, $this->height($browser, 'textarea_column_bottom'));
        });
    }

    #[Test]
    #[DataProvider('borders')]
    public function it_grows_to_fit_its_text_when_auto_expanding(string $name): void
    {
        $this->serveWith('form_components.auto_expand', true);

        $this->browse(function (Browser $browser) use ($name): void {
            $browser->visit('/');

            $height = $this->height($browser, $name);

            $browser->type($name, $this->lines());

            $this->assertGreaterThan($height, $this->height($browser, $name));
            $this->assertFits($browser, $name);
        });
    }

    #[Test]
    public function it_shrinks_once_text_is_removed_when_auto_expanding(): void
    {
        $this->serveWith('form_components.auto_expand', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $height = $this->height($browser, 'textarea_column_bottom');

            $browser->type('textarea_column_bottom', $this->lines())
                ->clear('textarea_column_bottom')
                ->type('textarea_column_bottom', 'One');

            $this->assertSame($height, $this->height($browser, 'textarea_column_bottom'));
        });
    }

    #[Test]
    public function it_fits_the_text_it_starts_with_when_auto_expanding(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertGreaterThan($this->height($browser, 'textarea_column_bottom'), $this->height($browser, 'textarea_filled'));
            $this->assertFits($browser, 'textarea_filled');
        });
    }

    /**
     * Textareas with each border style.
     *
     * @return array<string, array{string}>
     */
    public static function borders(): array
    {
        return [
            'bottom border' => ['textarea_column_bottom'],
            'full border' => ['textarea_column_squared'],
        ];
    }

    /**
     * Assert the textarea shows all of its text without scrolling.
     */
    private function assertFits(Browser $browser, string $name): void
    {
        $this->assertSame(
            $browser->script(sprintf('return document.getElementById(%s).scrollHeight;', json_encode($name)))[0],
            $browser->script(sprintf('return document.getElementById(%s).clientHeight;', json_encode($name)))[0],
        );
    }

    /**
     * Rendered height of a textarea in pixels.
     */
    private function height(Browser $browser, string $name): int
    {
        $height = $browser->script(sprintf('return document.getElementById(%s).offsetHeight;', json_encode($name)))[0];

        $this->assertIsInt($height);

        return $height;
    }

    /**
     * Text spanning more lines than the textarea shows.
     */
    private function lines(): string
    {
        return implode("\n", ['One', 'Two', 'Three', 'Four', 'Five', 'Six']);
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
