<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Button\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    /**
     * Buttons and links with each corner radius.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <form
                action="/submitted"
                method="GET"
            >
                <input
                    name="name"
                    value="Freddie"
                >

                <x-form::button name="save" />

                <x-form::button
                    name="preview"
                    type="button"
                />

                <x-form::button
                    name="publish"
                    disabled
                />
            </form>

            <x-form::button
                name="docs"
                link="/linked"
            />

            <x-form::button
                name="squared"
                border-radius="squared"
            />

            <x-form::button
                name="rounded_s"
                border-radius="rounded-s"
            />

            <x-form::button
                name="rounded_m"
                border-radius="rounded-m"
            />

            <x-form::button
                name="rounded"
                border-radius="rounded"
            />
            BLADE;
    }

    /**
     * Echo submitted forms and serve the linked page.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        parent::defineWebRoutes($router);

        $router->get('/submitted', fn (Request $request): string => 'Submitted '.$request->string('name'));
        $router->get('/linked', fn (): string => 'Linked');
    }

    #[Test]
    public function it_styles_the_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('rgb(0, 0, 0)', $this->style($browser, '#save', 'background-color'));
            $this->assertSame('rgb(255, 255, 255)', $this->style($browser, '#save', 'color'));
            $this->assertSame('16px', $this->style($browser, '#save', 'font-size'));
            $this->assertSame('pointer', $this->style($browser, '#save', 'cursor'));
        });
    }

    #[Test]
    public function it_centres_the_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $button = $this->rect($browser, '#save');
            $form = $this->rect($browser, 'form');

            $this->assertEqualsWithDelta($button['left'] - $form['left'], $form['right'] - $button['right'], 1);
        });
    }

    #[Test]
    public function it_inverts_its_colours_on_hover(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->mouseover('#save');

            $this->assertStyleSettles($browser, '#save', 'background-color', 'rgb(255, 255, 255)');
            $this->assertStyleSettles($browser, '#save', 'color', 'rgb(0, 0, 0)');
        });
    }

    #[Test]
    public function it_submits_its_form(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#save')
                ->waitForText('Submitted Freddie')
                ->assertPathIs('/submitted');
        });
    }

    #[Test]
    public function it_does_not_submit_as_a_plain_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#preview')
                ->pause(250)
                ->assertPathIs('/');
        });
    }

    #[Test]
    public function it_greys_out_a_disabled_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->assertDisabled('#publish');

            $this->assertSame('none', $this->style($browser, '#publish', 'pointer-events'));
            $this->assertNotSame($this->style($browser, '#save', 'color'), $this->style($browser, '#publish', 'color'));
        });
    }

    #[Test]
    public function it_outlines_a_button_focused_from_the_keyboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('none', $this->style($browser, '#save', 'outline-style'));

            $browser->keys('input[name="name"]', '{tab}');

            $this->assertFocused($browser, '#save');
            $this->assertSame('solid', $this->style($browser, '#save', 'outline-style'));
            $this->assertSame('rgb(0, 0, 0)', $this->style($browser, '#save', 'outline-color'));
        });
    }

    #[Test]
    public function it_follows_its_link(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#docs')
                ->waitForText('Linked')
                ->assertPathIs('/linked');
        });
    }

    #[Test]
    public function it_styles_a_link_like_a_button(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/');

            $this->assertSame('rgb(0, 0, 0)', $this->style($browser, '#docs', 'background-color'));
            $this->assertSame('rgb(255, 255, 255)', $this->style($browser, '#docs', 'color'));
            $this->assertSame('none', $this->style($browser, '#docs', 'text-decoration-line'));

            $button = $this->rect($browser, '#save');
            $link = $this->rect($browser, '#docs');

            $this->assertEqualsWithDelta($button['bottom'] - $button['top'], $link['bottom'] - $link['top'], 0.5);
        });
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_the_corners(string $id, string $radius): void
    {
        $this->browse(function (Browser $browser) use ($id, $radius): void {
            $browser->visit('/');

            $this->assertSame($radius, $this->style($browser, '#'.$id, 'border-top-left-radius'));
        });
    }

    /**
     * Buttons with the corner radius each one computes to.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function radii(): iterable
    {
        yield 'squared' => ['squared', '0px'];
        yield 'rounded-s' => ['roundedS', '8px'];
        yield 'rounded-m' => ['roundedM', '12px'];
        yield 'rounded' => ['rounded', '9999px'];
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
