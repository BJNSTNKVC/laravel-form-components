<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests\Browser\Integration;

use Bjnstnkvc\FormComponents\Tests\Browser\TestCase;
use Bjnstnkvc\FormComponents\Tests\Fixtures\Livewire\Fields;
use Laravel\Dusk\Browser;
use Livewire\LivewireServiceProvider;
use Override;
use PHPUnit\Framework\Attributes\Test;

class LivewireTest extends TestCase
{
    /**
     * A Livewire component adding a field on request.
     */
    #[Override]
    protected function page(): string
    {
        return '@livewire('.Fields::class.'::class)';
    }

    /**
     * Register the fields once Livewire has started Alpine.
     */
    #[Override]
    protected function script(): string
    {
        return 'livewire';
    }

    /**
     * Load Livewire alongside the package.
     *
     * @return list<class-string>
     */
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class];
    }

    #[Test]
    public function it_runs_on_the_alpine_livewire_brings(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')->waitUntil('window.Livewire && window.Alpine', 2);

            $this->assertTrue($browser->script('return window.Alpine.__fromLivewire === true;')[0]);
        });
    }

    #[Test]
    public function it_toggles_the_password_once_per_click(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('password', 'secret')
                ->click('label[for="password"] [x-ref="show"]')
                ->assertAttribute('#password', 'type', 'text');
        });
    }

    #[Test]
    public function it_runs_components_livewire_adds_later(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#add')
                ->waitFor('#search')
                ->type('search', 'Query')
                ->assertVisible('label[for="search"] [x-ref="clear"]')
                ->click('label[for="search"] [x-ref="clear"]')
                ->assertInputValue('search', '');
        });
    }

    #[Test]
    public function it_binds_fields_to_properties(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->type('email', 'john@example.com')
                ->type('#profile_firstName', 'John')
                ->click('label[for="terms"]')
                ->select('country', 'spain')
                ->click('label[for="plan_premium"]')
                ->click('#save')
                ->waitFor('#saved')
                ->assertSeeIn('#saved', 'john@example.com, John, Terms, spain, premium');
        });
    }

    #[Test]
    public function it_shows_errors_of_bound_properties(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#save')
                ->waitFor('label[for="email"] [role="alert"]');

            foreach (['email', 'profile_firstName', 'terms', 'country', 'plan_basic', 'plan_premium'] as $id) {
                $this->assertInvalid($browser, $id);
            }
        });
    }

    #[Test]
    public function it_hides_an_error_livewire_shows_later(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/')
                ->click('#save')
                ->waitFor('label[for="email"] [role="alert"]')
                ->type('email', 'john@example.com');

            $this->assertValid($browser, 'email');
        });
    }
}
