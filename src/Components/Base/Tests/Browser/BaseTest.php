<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Base\Tests\Browser;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class BaseTest extends TestCase
{
    /**
     * Forms submitting with each kind of method.
     */
    #[Override]
    protected function page(): string
    {
        return <<<'BLADE'
            <x-form::base
                action="/submitted"
                id="post"
            >
                <x-form::input
                    name="name"
                    id="post_name"
                />

                <x-form::button name="submit_post" />
            </x-form::base>

            <x-form::base
                action="/submitted"
                method="put"
                id="put"
            >
                <x-form::input
                    name="name"
                    id="put_name"
                />

                <x-form::button name="submit_put" />
            </x-form::base>

            <x-form::base
                action="/submitted"
                method="get"
                id="get"
            >
                <x-form::input
                    name="name"
                    id="get_name"
                />

                <x-form::button name="submit_get" />
            </x-form::base>
            BLADE;
    }

    /**
     * Echo the method and fields of a submitted form.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        parent::defineWebRoutes($router);

        $router->match(['GET', 'POST', 'PUT'], '/submitted', fn (Request $request): string => $request->method().' '.$request->string('name'));
    }

    #[Test]
    public function it_posts_its_fields(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('#post_name', 'Freddie')
                ->click('#submitPost')
                ->waitForText('POST Freddie')
                ->assertPathIs('/submitted');
        });
    }

    #[Test]
    public function it_submits_with_a_spoofed_method(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('#put_name', 'Freddie')
                ->click('#submitPut')
                ->waitForText('PUT Freddie')
                ->assertPathIs('/submitted');
        });
    }

    #[Test]
    public function it_keeps_the_csrf_token_out_of_the_url_of_get_forms(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('#get_name', 'Freddie')
                ->click('#submitGet')
                ->waitForText('GET Freddie')
                ->assertPathIs('/submitted')
                ->assertQueryStringHas('name', 'Freddie')
                ->assertQueryStringMissing('_token');
        });
    }
}
