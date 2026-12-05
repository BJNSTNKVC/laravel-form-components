<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests\Feature\Integration;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class BoundFieldsTest extends TestCase
{
    #[Test]
    #[DataProvider('fields')]
    public function it_names_the_field_after_its_bound_property(string $component): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::'.$component.' wire:model.live="profile.firstName" />')
            ->assertSee('wire:model.live="profile.firstName"', false)
            ->assertSee('name="profile.firstName"', false)
            ->assertSee('id="profile_firstName"', false)
            ->assertSee('for="profile_firstName"', false)
            ->assertSeeText('First Name');
    }

    #[Test]
    #[DataProvider('fields')]
    public function it_shows_the_error_of_its_bound_property(string $component): void
    {
        $this->withViewErrors(['profile.firstName' => 'The first name field is required.'])
            ->blade('<x-form::'.$component.' wire:model="profile.firstName" />')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="profile_firstName-error"', false)
            ->assertSeeInOrder(['id="profile_firstName-error"', 'role="alert"', 'The first name field is required.'], false);
    }

    /**
     * Every component rendering a form field.
     *
     * @return iterable<string, array{string}>
     */
    public static function fields(): iterable
    {
        foreach (['checkbox', 'date', 'date-time', 'email', 'file', 'input', 'password', 'radio', 'search', 'select', 'textarea', 'time'] as $component) {
            yield $component => [$component];
        }
    }
}
