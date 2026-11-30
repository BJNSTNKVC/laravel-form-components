<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\File\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class FileTest extends TestCase
{
    /**
     * Files with each label type and border, a value, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::file
                name="file_column_bottom"
                title="File"
                label-type="column"
                border="bottom"
                multiple
            />

            <x-form::file
                name="file_column_rounded_s"
                title="File"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::file
                name="file_row"
                title="File"
                label-type="row"
            />

            <x-form::file
                name="file_floating_bottom"
                title="File"
                label-type="floating"
                border="bottom"
            />

            <x-form::file
                name="file_floating_rounded_s"
                title="File"
                label-type="floating"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::file
                name="file_value"
                title="File"
                value="report.pdf"
            />

            @php($icon = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" /></svg>')

            <x-form::file
                name="file_icon"
                title="File"
                border="full"
                :icon="$icon"
            />

            <x-form::file
                name="file_error"
                title="File"
                invalidated-title="true"
            />

            <x-form::file
                name="file_plain_error"
                title="File"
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
            'file_error' => 'The file field is required.',
            'file_plain_error' => 'The file field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $holder = $this->holder('file_column_bottom');

            $this->assertSame('40px', $this->style($browser, $holder, 'height'));
            $this->assertSame('0px', $this->style($browser, $holder, 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, $holder, 'border-bottom-width'));
            $this->assertSame('0', $this->style($browser, '#file_column_bottom', 'opacity'));
        });
    }

    #[Test]
    public function it_covers_the_field_with_the_file_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame(
                $this->rect($browser, 'label[for="file_column_bottom"]'),
                $this->rect($browser, '#file_column_bottom'),
            );
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#file_column_bottom-title');
            $holder = $this->rect($browser, $this->holder('file_column_bottom'));

            $this->assertLessThanOrEqual($holder['top'], $title['bottom']);
            $this->assertSame($holder['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#file_row-title');
            $holder = $this->rect($browser, $this->holder('file_row'));

            $this->assertLessThanOrEqual($holder['left'], $title['right']);
            $this->assertSame($holder['top'], $title['top']);
        });
    }

    #[Test]
    public function it_shows_the_name_of_the_chosen_file(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->attach('#file_column_bottom', __FILE__)
                ->assertValue($this->holder('file_column_bottom'), 'FileTest.php');
        });
    }

    #[Test]
    public function it_shows_the_number_of_chosen_files(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->choose($browser, 'file_column_bottom', ['one.txt', 'two.txt']);

            $browser->assertValue($this->holder('file_column_bottom'), '2 files');
        });
    }

    #[Test]
    public function it_shows_the_value_until_a_file_is_chosen(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertValue($this->holder('file_value'), 'report.pdf');

            $this->choose($browser, 'file_value', ['photo.png']);

            $browser->assertValue($this->holder('file_value'), 'photo.png');

            $this->choose($browser, 'file_value', []);

            $browser->assertValue($this->holder('file_value'), 'report.pdf');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_file_is_chosen(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#file_floating_bottom-title', 'opacity', '0');

            $browser->attach('file_floating_bottom', __FILE__);

            $this->assertStyleSettles($browser, '#file_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#file_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_opens_the_notch_once_a_file_is_chosen(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'file_floating_rounded_s');

            $browser->attach('file_floating_rounded_s', __FILE__);

            $this->assertRisenTitle($browser, 'file_floating_rounded_s');
        });
    }

    #[Test]
    public function it_outlines_the_field_on_keyboard_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, $this->holder('file_column_rounded_s'), 'outline-width'));

            $browser->script('document.getElementById("file_column_rounded_s").focus();');

            $this->assertFocused($browser, '#file_column_rounded_s');
            $this->assertSame('2px', $this->style($browser, $this->holder('file_column_rounded_s'), 'outline-width'));
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, $this->holder('file_column_rounded_s'), 'border-top-width'));
            $this->assertSame('8px', $this->style($browser, $this->holder('file_column_rounded_s'), 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The file field is required.');

            $this->assertInvalid($browser, 'file_error');
            $this->assertInvalidTitle($browser, 'file_error');
            $this->assertSame(
                $this->style($browser, 'label[for="file_error"] [role="alert"]', 'color'),
                $this->style($browser, $this->holder('file_error'), 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'file_plain_error');
            $this->assertValidTitle($browser, 'file_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_a_file_is_chosen_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->attach('file_error', __FILE__);

            $this->assertInvalid($browser, 'file_error');
            $this->assertInvalidTitle($browser, 'file_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_file_is_chosen(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->attach('file_error', __FILE__);

            $this->assertValid($browser, 'file_error');
            $this->assertValidTitle($browser, 'file_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_file_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->attach('file_error', __FILE__);

            $this->choose($browser, 'file_error', []);

            $this->assertInvalid($browser, 'file_error');
            $this->assertInvalidTitle($browser, 'file_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_field(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="file_icon"] > [aria-hidden="true"]');
            $holder = $this->rect($browser, $this->holder('file_icon'));

            $this->assertSame($holder['right'], $icon['right']);
            $this->assertSame($holder['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, $this->holder('file_icon'), 'padding-right'));
        });
    }

    /**
     * Selector of the text showing a field's chosen files.
     */
    private function holder(string $field): string
    {
        return '#'.$field.' ~ [x-ref="holder"]';
    }

    /**
     * Choose files by name, as a user picking them would.
     *
     * @param  list<string>  $names
     */
    private function choose(Browser $browser, string $field, array $names): void
    {
        $browser->script(sprintf(
            'const input = document.getElementById(%s);
            const transfer = new DataTransfer();
            %s.forEach((name) => transfer.items.add(new File([""], name)));
            input.files = transfer.files;
            input.dispatchEvent(new Event("input", { bubbles: true }));',
            json_encode($field),
            json_encode($names),
        ));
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
