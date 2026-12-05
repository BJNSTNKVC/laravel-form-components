<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests;

use Bjnstnkvc\FormComponents\Tests\Concerns\LoadsThePackage;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\View\Component;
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
     * Data the component's view renders with, given its attributes.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    protected function rendered(Component $component, array $attributes = []): array
    {
        $view = $component->withAttributes($attributes)->resolveView();

        $this->assertInstanceOf(Closure::class, $view);

        $view = $view($data = $component->data());

        $this->assertInstanceOf(View::class, $view);

        /** @var array<string, mixed> */
        return $view->with($data)->getData();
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
