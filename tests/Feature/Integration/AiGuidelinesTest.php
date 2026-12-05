<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests\Feature\Integration;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class AiGuidelinesTest extends TestCase
{
    #[Test]
    public function it_renders_the_guidelines_without_running_their_examples(): void
    {
        $rendered = Blade::render($this->guidelines());

        $this->assertStringContainsString("action=\"{{ route('profile.update') }}\"", $rendered);
        $this->assertStringContainsString('<x-form::input', $rendered);
        $this->assertStringContainsString('@componentStyles', $rendered);
        $this->assertStringNotContainsString('x-data=', $rendered);
    }

    #[Test]
    #[DataProvider('components')]
    public function it_names_every_component_in_the_guidelines(string $component): void
    {
        $this->assertStringContainsString('`<x-form::'.$component.'>`', $this->guidelines());
    }

    #[Test]
    #[DataProvider('components')]
    public function it_names_every_component_in_the_skill(string $component): void
    {
        $this->assertStringContainsString('`'.$component.'`', $this->skill());
    }

    #[Test]
    public function it_describes_the_skill_in_its_front_matter(): void
    {
        $this->assertMatchesRegularExpression('/\A---\nname: form-components-development\ndescription: \S.+\n---\n/', $this->skill());
    }

    #[Test]
    public function it_points_the_guidelines_at_the_skill(): void
    {
        $this->assertStringContainsString('`form-components-development` skill', $this->guidelines());
    }

    /**
     * Components the package registers.
     *
     * @return iterable<string, array{string}>
     */
    public static function components(): iterable
    {
        /** @var array{components: array<string, class-string>} $config */
        $config = require __DIR__.'/../../../src/config/form_components.php';

        foreach (array_keys($config['components']) as $component) {
            yield $component => [$component];
        }
    }

    /**
     * Contents of the guidelines Laravel Boost loads.
     */
    private function guidelines(): string
    {
        return (string) file_get_contents(__DIR__.'/../../../resources/boost/guidelines/core.blade.php');
    }

    /**
     * Contents of the skill Laravel Boost installs.
     */
    private function skill(): string
    {
        return (string) file_get_contents(__DIR__.'/../../../resources/boost/skills/form-components-development/SKILL.md');
    }
}
