<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Checkbox\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class CheckboxTest extends TestCase
{
    /**
     * Checkboxes and switches in each position, checked and with errors.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::checkbox
                name="checkbox_error"
                title="Checkbox"
                switch="false"
                invalidated-title="true"
            />

            <x-form::checkbox
                name="checkbox_left"
                title="Checkbox"
                switch="false"
                position="left"
            />

            <x-form::checkbox
                name="checkbox_switch"
                title="Switch"
                switch="true"
            />

            <x-form::checkbox
                name="checkbox_switch_left"
                title="Switch"
                switch="true"
                position="left"
            />

            <x-form::checkbox
                name="checkbox_checked"
                title="Checked"
                switch="false"
                checked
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
            'checkbox_error' => 'The checkbox field is required.',
            'checkbox_left' => 'The checkbox field is required.',
            'checkbox_switch_left' => 'The switch field is required.',
        ];
    }

    #[Test]
    public function it_styles_a_plain_checkbox(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('16px', $this->style($browser, '#checkbox_checked', 'width'));
            $this->assertSame('16px', $this->style($browser, '#checkbox_checked', 'height'));
            $this->assertSame('pointer', $this->style($browser, '#checkbox_checked', 'cursor'));
            $this->assertSame('rgb(0, 0, 0)', $this->style($browser, '#checkbox_checked', 'accent-color'));
        });
    }

    #[Test]
    public function it_places_the_title_before_the_checkbox(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#checkbox_error-title');
            $checkbox = $this->rect($browser, '#checkbox_error');

            $this->assertLessThanOrEqual($checkbox['left'], $title['right']);
            $this->assertLessThan($checkbox['bottom'], $title['top']);
            $this->assertGreaterThan($checkbox['top'], $title['bottom']);
        });
    }

    #[Test]
    public function it_toggles_when_the_title_is_clicked(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#checkbox_left-title')
                ->assertChecked('#checkbox_left')
                ->click('#checkbox_left-title')
                ->assertNotChecked('#checkbox_left');
        });
    }

    #[Test]
    public function it_centres_a_checkbox_by_default(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $field = $this->rect($browser, 'label[for="checkbox_switch"]');
            $page = $this->rect($browser, 'body');

            $this->assertEqualsWithDelta($page['left'] + $page['right'], $field['left'] + $field['right'], 1);
            $this->assertSame($page['left'], $this->rect($browser, 'label[for="checkbox_left"]')['left']);
        });
    }

    #[Test]
    public function it_places_the_error_below_a_centred_checkbox(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="checkbox_error"] [role="alert"]');
            $title = $this->rect($browser, '#checkbox_error-title');
            $checkbox = $this->rect($browser, '#checkbox_error');

            $this->assertGreaterThanOrEqual($checkbox['bottom'], $error['top']);
            $this->assertSame($title['left'], $error['left']);
        });
    }

    #[Test]
    public function it_places_the_error_beside_a_checkbox_on_the_left(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="checkbox_left"] [role="alert"]');
            $checkbox = $this->rect($browser, '#checkbox_left');

            $this->assertGreaterThan($checkbox['right'], $error['left']);
            $this->assertLessThan($checkbox['bottom'], $error['top']);
        });
    }

    #[Test]
    public function it_highlights_an_invalid_checkbox(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The checkbox field is required.');

            $this->assertInvalid($browser, 'checkbox_error');
            $this->assertInvalidTitle($browser, 'checkbox_error');
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'checkbox_left');
            $this->assertValidTitle($browser, 'checkbox_left');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_checked_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->check('checkbox_error');

            $this->assertInvalid($browser, 'checkbox_error');
            $this->assertInvalidTitle($browser, 'checkbox_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_checked(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->check('checkbox_error');

            $this->assertValid($browser, 'checkbox_error');
            $this->assertValidTitle($browser, 'checkbox_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_unchecked(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->check('checkbox_error')
                ->uncheck('checkbox_error');

            $this->assertInvalid($browser, 'checkbox_error');
            $this->assertInvalidTitle($browser, 'checkbox_error');
        });
    }

    #[Test]
    public function it_hides_the_error_of_a_switch_once_turned_on(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#checkbox_switch_left-title');

            $this->assertValid($browser, 'checkbox_switch_left');
        });
    }

    #[Test]
    public function it_draws_a_switch(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('38px', $this->style($browser, 'label[for="checkbox_switch"] i', 'width'));
            $this->assertSame('22px', $this->style($browser, 'label[for="checkbox_switch"] i', 'height'));
            $this->assertSame('1px', $this->style($browser, '#checkbox_switch', 'width'));
        });
    }

    #[Test]
    public function it_fills_a_switch_once_turned_on(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertNotSame('rgb(0, 0, 0)', $this->style($browser, 'label[for="checkbox_switch"] i', 'background-color'));

            $browser->click('#checkbox_switch-title')->assertChecked('#checkbox_switch');

            $this->assertStyleSettles($browser, 'label[for="checkbox_switch"] i', 'background-color', 'rgb(0, 0, 0)');
        });
    }

    #[Test]
    public function it_keeps_a_switch_on_the_left_clear_of_its_error(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="checkbox_switch_left"] [role="alert"]');
            $switch = $this->rect($browser, 'label[for="checkbox_switch_left"] i');

            $this->assertGreaterThan($switch['right'], $error['left']);
        });
    }

    #[Test]
    public function it_turns_a_switch_on_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#checkbox_left', '{tab}');

            $this->assertFocused($browser, '#checkbox_switch');

            $browser->keys('#checkbox_switch', '{space}')->assertChecked('#checkbox_switch');
        });
    }

    #[Test]
    public function it_outlines_a_switch_focused_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('none', $this->style($browser, 'label[for="checkbox_switch"] i', 'outline-style'));

            $browser->keys('#checkbox_left', '{tab}');

            $this->assertSame('solid', $this->style($browser, 'label[for="checkbox_switch"] i', 'outline-style'));
        });
    }

    #[Test]
    public function it_starts_checked(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertChecked('#checkbox_checked')
                ->assertNotChecked('#checkbox_left');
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
