<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Password\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class PasswordTest extends TestCase
{
    /**
     * Selector of the button that shows the password.
     */
    private const string SHOW = 'label[for="password_column_bottom"] [x-ref="show"]';

    /**
     * Selector of the button that hides the password.
     */
    private const string HIDE = 'label[for="password_column_bottom"] [x-ref="hide"]';

    /**
     * Passwords with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::password
                name="password_column_bottom"
                title="Password"
                label-type="column"
                border="bottom"
                border-radius="squared"
            />

            <x-form::password
                name="password_column_squared"
                title="Password"
                label-type="column"
                border="full"
                border-radius="squared"
            />

            <x-form::password
                name="password_column_rounded_s"
                title="Password"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::password
                name="password_row"
                title="Password"
                label-type="row"
            />

            <x-form::password
                name="password_floating_bottom"
                title="Password"
                label-type="floating"
                border="bottom"
            />

            <x-form::password
                name="password_floating_squared"
                title="Password"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::password
                name="password_icon"
                title="Password"
                border="full"
            />

            <x-form::password
                name="password_error"
                title="Password"
                invalidated-title="true"
            />

            <x-form::password
                name="password_plain_error"
                title="Password"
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
            'password_error' => 'The password field is required.',
            'password_plain_error' => 'The password field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#password_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#password_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#password_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#password_column_bottom-title');
            $input = $this->rect($browser, '#password_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#password_row-title');
            $input = $this->rect($browser, '#password_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_value_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#password_floating_bottom-title', 'opacity', '0');

            $browser->type('password_floating_bottom', 'correct-horse');

            $this->assertStyleSettles($browser, '#password_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#password_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_on_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#password_floating_bottom');

            $this->assertStyleSettles($browser, '#password_floating_bottom-title', 'opacity', '1');
            $this->assertSame('rgba(0, 0, 0, 0)', $browser->script(
                'return getComputedStyle(document.getElementById("password_floating_bottom"), "::placeholder").color;',
            )[0]);
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#password_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#password_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'password_floating_squared');

            $browser->type('password_floating_squared', 'correct-horse');

            $this->assertRisenTitle($browser, 'password_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#password_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#password_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The password field is required.');

            $this->assertInvalid($browser, 'password_error');
            $this->assertInvalidTitle($browser, 'password_error');
            $this->assertSame(
                $this->style($browser, 'label[for="password_error"] [role="alert"]', 'color'),
                $this->style($browser, '#password_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#password_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#password_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'password_plain_error');
            $this->assertValidTitle($browser, 'password_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_while_typing_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('password_error', 'correct-horse');

            $this->assertInvalid($browser, 'password_error');
            $this->assertInvalidTitle($browser, 'password_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_value_is_typed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('password_error', 'correct-horse');

            $this->assertValid($browser, 'password_error');
            $this->assertValidTitle($browser, 'password_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_value_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('password_error', 'a')
                ->keys('#password_error', '{backspace}');

            $this->assertInvalid($browser, 'password_error');
            $this->assertInvalidTitle($browser, 'password_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="password_icon"] [aria-hidden="true"]');
            $show = $this->rect($browser, 'label[for="password_icon"] [x-ref="show"]');
            $input = $this->rect($browser, '#password_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertLessThanOrEqual($icon['left'], $show['right']);
            $this->assertSame('70px', $this->style($browser, '#password_icon', 'padding-right'));
        });
    }

    #[Test]
    public function it_hides_the_password_by_default(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertAttribute('#password_column_bottom', 'type', 'password')
                ->assertVisible(self::SHOW)
                ->assertMissing(self::HIDE);
        });
    }

    #[Test]
    public function it_reveals_the_password(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('password_column_bottom', 'secret')
                ->click(self::SHOW)
                ->assertAttribute('#password_column_bottom', 'type', 'text')
                ->assertInputValue('password_column_bottom', 'secret')
                ->assertMissing(self::SHOW)
                ->assertVisible(self::HIDE);
        });
    }

    #[Test]
    public function it_hides_the_password_again(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click(self::SHOW)
                ->click(self::HIDE)
                ->assertAttribute('#password_column_bottom', 'type', 'password')
                ->assertVisible(self::SHOW)
                ->assertMissing(self::HIDE);
        });
    }

    #[Test]
    public function it_moves_focus_to_the_hide_button_once_revealed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click(self::SHOW);

            $this->assertFocused($browser, self::HIDE);
        });
    }

    #[Test]
    public function it_moves_focus_to_the_show_button_once_hidden(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click(self::SHOW)
                ->click(self::HIDE);

            $this->assertFocused($browser, self::SHOW);
        });
    }

    #[Test]
    public function it_reveals_the_password_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->keys('#password_column_bottom', '{tab}', '{enter}')
                ->assertAttribute('#password_column_bottom', 'type', 'text');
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
