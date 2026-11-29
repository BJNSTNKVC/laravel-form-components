<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Email\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class EmailTest extends TestCase
{
    /**
     * Emails with each label type, border and radius, an icon and an error.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::email
                name="email_column_bottom"
                title="Email"
                label-type="column"
                border="bottom"
                border-radius="squared"
            />

            <x-form::email
                name="email_column_squared"
                title="Email"
                label-type="column"
                border="full"
                border-radius="squared"
            />

            <x-form::email
                name="email_column_rounded_s"
                title="Email"
                label-type="column"
                border="full"
                border-radius="rounded-s"
            />

            <x-form::email
                name="email_row"
                title="Email"
                label-type="row"
            />

            <x-form::email
                name="email_floating_bottom"
                title="Email"
                label-type="floating"
                border="bottom"
            />

            <x-form::email
                name="email_floating_squared"
                title="Email"
                label-type="floating"
                border="full"
                border-radius="squared"
            />

            <x-form::email
                name="email_icon"
                title="Email"
                border="full"
            />

            <x-form::email
                name="email_error"
                title="Email"
                invalidated-title="true"
            />

            <x-form::email
                name="email_plain_error"
                title="Email"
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
            'email_error' => 'The email field is required.',
            'email_plain_error' => 'The email field is required.',
        ];
    }

    #[Test]
    public function it_styles_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('40px', $this->style($browser, '#email_column_bottom', 'height'));
            $this->assertSame('0px', $this->style($browser, '#email_column_bottom', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#email_column_bottom', 'border-bottom-width'));
        });
    }

    #[Test]
    public function it_only_accepts_an_email_address(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('email_column_bottom', 'freddie');

            $this->assertFalse($browser->script('return document.getElementById("email_column_bottom").checkValidity();')[0]);

            $browser->type('email_column_bottom', 'freddie@example.com');

            $this->assertTrue($browser->script('return document.getElementById("email_column_bottom").checkValidity();')[0]);
        });
    }

    #[Test]
    public function it_places_a_column_title_above_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#email_column_bottom-title');
            $input = $this->rect($browser, '#email_column_bottom');

            $this->assertLessThanOrEqual($input['top'], $title['bottom']);
            $this->assertSame($input['left'], $title['left']);
        });
    }

    #[Test]
    public function it_places_a_row_title_beside_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#email_row-title');
            $input = $this->rect($browser, '#email_row');

            $this->assertLessThanOrEqual($input['left'], $title['right']);
            $this->assertSame($input['top'], $title['top']);
        });
    }

    #[Test]
    public function it_raises_the_floating_title_once_a_value_is_typed(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertStyleSettles($browser, '#email_floating_bottom-title', 'opacity', '0');

            $browser->type('email_floating_bottom', 'freddie@example.com');

            $this->assertStyleSettles($browser, '#email_floating_bottom-title', 'opacity', '1');
            $this->assertStyleSettles($browser, '#email_floating_bottom-title', 'top', '-8px');
        });
    }

    #[Test]
    public function it_raises_the_floating_title_on_focus(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#email_floating_bottom');

            $this->assertStyleSettles($browser, '#email_floating_bottom-title', 'opacity', '1');
            $this->assertSame('rgba(0, 0, 0, 0)', $browser->script(
                'return getComputedStyle(document.getElementById("email_floating_bottom"), "::placeholder").color;',
            )[0]);
        });
    }

    #[Test]
    public function it_draws_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('2px', $this->style($browser, '#email_column_squared', 'border-top-width'));
            $this->assertSame('2px', $this->style($browser, '#email_column_squared', 'border-left-width'));
        });
    }

    #[Test]
    public function it_opens_the_notch_when_a_floating_title_rises(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertRestingTitle($browser, 'email_floating_squared');

            $browser->type('email_floating_squared', 'freddie@example.com');

            $this->assertRisenTitle($browser, 'email_floating_squared');
        });
    }

    #[Test]
    public function it_rounds_the_corners_of_a_full_border(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('0px', $this->style($browser, '#email_column_squared', 'border-top-left-radius'));
            $this->assertSame('8px', $this->style($browser, '#email_column_rounded_s', 'border-top-left-radius'));
        });
    }

    #[Test]
    public function it_highlights_an_invalid_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The email field is required.');

            $this->assertInvalid($browser, 'email_error');
            $this->assertInvalidTitle($browser, 'email_error');
            $this->assertSame(
                $this->style($browser, 'label[for="email_error"] [role="alert"]', 'color'),
                $this->style($browser, '#email_error', 'border-bottom-color'),
            );
            $this->assertNotSame(
                $this->style($browser, '#email_column_bottom', 'border-bottom-color'),
                $this->style($browser, '#email_error', 'border-bottom-color'),
            );
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'email_plain_error');
            $this->assertValidTitle($browser, 'email_plain_error');
        });
    }

    #[Test]
    public function it_keeps_the_error_while_typing_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('email_error', 'freddie@example.com');

            $this->assertInvalid($browser, 'email_error');
            $this->assertInvalidTitle($browser, 'email_error');
        });
    }

    #[Test]
    public function it_hides_the_error_once_a_value_is_typed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->type('email_error', 'freddie@example.com');

            $this->assertValid($browser, 'email_error');
            $this->assertValidTitle($browser, 'email_error');
        });
    }

    #[Test]
    public function it_shows_the_error_again_once_the_value_is_removed(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('email_error', 'a')
                ->keys('#email_error', '{backspace}');

            $this->assertInvalid($browser, 'email_error');
            $this->assertInvalidTitle($browser, 'email_error');
        });
    }

    #[Test]
    public function it_places_the_icon_at_the_end_of_the_input(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $icon = $this->rect($browser, 'label[for="email_icon"] [aria-hidden="true"]');
            $input = $this->rect($browser, '#email_icon');

            $this->assertSame($input['right'], $icon['right']);
            $this->assertSame($input['top'], $icon['top']);
            $this->assertSame('40px', $this->style($browser, '#email_icon', 'padding-right'));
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
