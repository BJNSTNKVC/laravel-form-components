<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Error\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class ErrorTest extends TestCase
{
    /**
     * Errors with one message, several messages and hidden.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::error
                name="email"
                id="email-error"
            />

            <x-form::error
                name="password"
                id="password-error"
            />

            <x-form::error
                name="name"
                id="name-error"
                hidden
            />
            BLADE;
    }

    /**
     * Validation errors shown on the page.
     *
     * @return array<string, string|list<string>>
     */
    #[Override]
    protected function errors(): array
    {
        return [
            'email' => 'The email field is required.',
            'password' => ['The password field must be at least 8 characters.', 'The password field must contain a number.'],
            'name' => 'The name field is required.',
        ];
    }

    #[Test]
    public function it_shows_the_message(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertVisible('#email-error')
                ->assertSeeIn('#email-error', 'The email field is required.');
        });
    }

    #[Test]
    public function it_shows_the_message_in_the_danger_colour(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('oklch(0.577 0.245 27.325)', $this->style($browser, '#email-error', 'color'));
        });
    }

    #[Test]
    public function it_shows_a_lighter_message_in_dark_mode(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->script('document.documentElement.classList.add("dark");');

            $this->assertSame('oklch(0.704 0.191 22.216)', $this->style($browser, '#email-error', 'color'));
        });
    }

    #[Test]
    public function it_shows_each_message_on_its_own_line(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertSeeIn('#password-error strong:first-child', 'The password field must be at least 8 characters.')
                ->assertSeeIn('#password-error strong:last-child', 'The password field must contain a number.');

            $tops = $browser->script(
                'return [...document.querySelectorAll("#password-error strong")].map((message) => message.getBoundingClientRect().top);',
            )[0];

            $this->assertIsArray($tops);
            $this->assertGreaterThan($tops[0], $tops[1]);
        });
    }

    #[Test]
    public function it_stays_hidden_until_shown(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertPresent('#name-error')
                ->assertMissing('#name-error')
                ->script('document.getElementById("name-error").hidden = false;');

            $browser->assertVisible('#name-error');
        });
    }
}
