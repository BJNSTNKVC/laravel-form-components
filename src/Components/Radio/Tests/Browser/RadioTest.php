<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Radio\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class RadioTest extends TestCase
{
    /**
     * A group of radios, plus radios and switches in each position.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::radio
                name="plan"
                value="basic"
                switch="false"
                invalidated-title="true"
            />

            <x-form::radio
                name="plan"
                value="pro"
                switch="false"
                invalidated-title="true"
            />

            <x-form::radio
                name="radio_left"
                title="Radio"
                switch="false"
                position="left"
            />

            <x-form::radio
                name="radio_switch"
                title="Switch"
                switch="true"
            />

            <x-form::radio
                name="radio_switch_left"
                title="Switch"
                switch="true"
                position="left"
            />

            <x-form::radio
                name="radio_checked"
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
            'plan' => 'The plan field is required.',
            'radio_left' => 'The radio field is required.',
            'radio_switch_left' => 'The switch field is required.',
        ];
    }

    #[Test]
    public function it_styles_a_plain_radio(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('16px', $this->style($browser, '#radio_checked', 'width'));
            $this->assertSame('16px', $this->style($browser, '#radio_checked', 'height'));
            $this->assertSame('pointer', $this->style($browser, '#radio_checked', 'cursor'));
            $this->assertSame('rgb(0, 0, 0)', $this->style($browser, '#radio_checked', 'accent-color'));
        });
    }

    #[Test]
    public function it_places_the_title_before_the_radio(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $title = $this->rect($browser, '#plan_basic-title');
            $radio = $this->rect($browser, '#plan_basic');

            $this->assertLessThanOrEqual($radio['left'], $title['right']);
            $this->assertLessThan($radio['bottom'], $title['top']);
            $this->assertGreaterThan($radio['top'], $title['bottom']);
        });
    }

    #[Test]
    public function it_chooses_when_the_title_is_clicked(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertNotChecked('#radio_left')
                ->click('#radio_left-title')
                ->assertChecked('#radio_left');
        });
    }

    #[Test]
    public function it_chooses_one_option_of_a_group(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#plan_basic')
                ->assertChecked('#plan_basic')
                ->click('#plan_pro-title')
                ->assertChecked('#plan_pro')
                ->assertNotChecked('#plan_basic')
                ->assertInputValue('#plan_pro', 'pro');
        });
    }

    #[Test]
    public function it_centres_a_radio_by_default(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $field = $this->rect($browser, 'label[for="radio_switch"]');
            $page = $this->rect($browser, 'body');

            $this->assertEqualsWithDelta($page['left'] + $page['right'], $field['left'] + $field['right'], 1);
            $this->assertSame($page['left'], $this->rect($browser, 'label[for="radio_left"]')['left']);
        });
    }

    #[Test]
    public function it_places_the_error_below_a_centred_radio(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="plan_basic"] [role="alert"]');
            $title = $this->rect($browser, '#plan_basic-title');
            $radio = $this->rect($browser, '#plan_basic');

            $this->assertGreaterThanOrEqual($radio['bottom'], $error['top']);
            $this->assertSame($title['left'], $error['left']);
        });
    }

    #[Test]
    public function it_places_the_error_beside_a_radio_on_the_left(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="radio_left"] [role="alert"]');
            $radio = $this->rect($browser, '#radio_left');

            $this->assertGreaterThan($radio['right'], $error['left']);
            $this->assertLessThan($radio['bottom'], $error['top']);
        });
    }

    #[Test]
    public function it_highlights_an_invalid_radio(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertSee('The plan field is required.');

            $this->assertInvalid($browser, 'plan_basic');
            $this->assertInvalidTitle($browser, 'plan_basic');
            $this->assertInvalid($browser, 'plan_pro');
            $this->assertInvalidTitle($browser, 'plan_pro');
        });
    }

    #[Test]
    public function it_leaves_the_title_alone_without_an_invalidated_title(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertInvalid($browser, 'radio_left');
            $this->assertValidTitle($browser, 'radio_left');
        });
    }

    #[Test]
    public function it_keeps_the_error_once_chosen_when_not_interactive(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#plan_basic');

            $this->assertInvalid($browser, 'plan_basic');
            $this->assertInvalidTitle($browser, 'plan_basic');
        });
    }

    #[Test]
    public function it_hides_the_error_once_chosen(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#plan_basic');

            $this->assertValid($browser, 'plan_basic');
            $this->assertValidTitle($browser, 'plan_basic');
        });
    }

    #[Test]
    public function it_hides_the_error_of_every_option_once_one_is_chosen(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#plan_pro');

            $this->assertValid($browser, 'plan_basic');
            $this->assertValidTitle($browser, 'plan_basic');
            $this->assertValid($browser, 'plan_pro');
            $this->assertValidTitle($browser, 'plan_pro');
            $this->assertInvalid($browser, 'radio_left');
        });
    }

    #[Test]
    public function it_hides_the_error_of_a_switch_once_turned_on(): void
    {
        $this->serveWith('form_components.interactive', true);

        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->click('#radio_switch_left-title');

            $this->assertValid($browser, 'radio_switch_left');
        });
    }

    #[Test]
    public function it_draws_a_switch(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('38px', $this->style($browser, 'label[for="radio_switch"] i', 'width'));
            $this->assertSame('22px', $this->style($browser, 'label[for="radio_switch"] i', 'height'));
            $this->assertSame('1px', $this->style($browser, '#radio_switch', 'width'));
        });
    }

    #[Test]
    public function it_fills_a_switch_once_turned_on(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertNotSame('rgb(0, 0, 0)', $this->style($browser, 'label[for="radio_switch"] i', 'background-color'));

            $browser->click('#radio_switch-title')->assertChecked('#radio_switch');

            $this->assertStyleSettles($browser, 'label[for="radio_switch"] i', 'background-color', 'rgb(0, 0, 0)');
        });
    }

    #[Test]
    public function it_keeps_a_switch_on_the_left_clear_of_its_error(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $error = $this->rect($browser, 'label[for="radio_switch_left"] [role="alert"]');
            $switch = $this->rect($browser, 'label[for="radio_switch_left"] i');

            $this->assertGreaterThan($switch['right'], $error['left']);
        });
    }

    #[Test]
    public function it_turns_a_switch_on_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->keys('#radio_left', '{tab}');

            $this->assertFocused($browser, '#radio_switch');

            $browser->keys('#radio_switch', '{space}')->assertChecked('#radio_switch');
        });
    }

    #[Test]
    public function it_outlines_a_switch_focused_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('none', $this->style($browser, 'label[for="radio_switch"] i', 'outline-style'));

            $browser->keys('#radio_left', '{tab}');

            $this->assertSame('solid', $this->style($browser, 'label[for="radio_switch"] i', 'outline-style'));
        });
    }

    #[Test]
    public function it_starts_checked(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->assertChecked('#radio_checked')
                ->assertNotChecked('#radio_left');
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
