<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests;

use Bjnstnkvc\FormComponents\Tests\Concerns\LoadsThePackage;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    use LoadsThePackage;

    /**
     * Path to the SVG icon fixture.
     */
    protected function iconFile(): string
    {
        return __DIR__.'/Fixtures/icon.svg';
    }

    /**
     * Markup of the SVG icon fixture.
     */
    protected function iconMarkup(): string
    {
        return trim((string) file_get_contents($this->iconFile()));
    }

    /**
     * Flash old input as if a submission failed validation.
     *
     * @param  array<string, mixed>  $input
     */
    protected function withOldInput(array $input): static
    {
        $session = $this->app?->make('session.store');

        $this->assertInstanceOf(Store::class, $session);

        $session->flashInput($input);

        request()->setLaravelSession($session);

        return $this;
    }

    /**
     * Switch to a locale translating the given package lines.
     *
     * @param  array<string, string>  $lines
     */
    protected function translate(string $locale, array $lines): void
    {
        Lang::addLines($lines, $locale, 'form-components');
        App::setLocale($locale);
    }
}
