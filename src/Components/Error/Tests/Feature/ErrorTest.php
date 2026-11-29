<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Error\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ErrorTest extends TestCase
{
    #[Test]
    public function it_renders_the_validation_message(): void
    {
        $this->withViewErrors(['email' => 'The email field is required.'])
            ->blade('<x-form::error name="email" />')
            ->assertSee('role="alert"', false)
            ->assertSee('The email field is required.', false);
    }

    #[Test]
    public function it_renders_the_message_in_the_danger_colour(): void
    {
        $this->withViewErrors(['email' => 'The email field is required.'])
            ->blade('<x-form::error name="email" />')
            ->assertSee('fc:text-danger');
    }

    #[Test]
    public function it_renders_every_message_of_its_field(): void
    {
        $this->withViewErrors(['password' => ['The password field must be at least 8 characters.', 'The password field must contain a number.']])
            ->blade('<x-form::error name="password" />')
            ->assertSeeInOrder([
                '<strong class="fc:block fc:text-xs fc:leading-4">The password field must be at least 8 characters.</strong>',
                '<strong class="fc:block fc:text-xs fc:leading-4">The password field must contain a number.</strong>',
            ], false);
    }

    #[Test]
    public function it_renders_nothing_without_an_error(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::error name="email" />')
            ->assertDontSee('role="alert"', false);
    }

    #[Test]
    public function it_leaves_out_errors_of_other_fields(): void
    {
        $this->withViewErrors(['name' => 'The name field is required.'])
            ->blade('<x-form::error name="email" />')
            ->assertDontSee('role="alert"', false)
            ->assertDontSee('The name field is required.', false);
    }

    #[Test]
    public function it_escapes_the_messages(): void
    {
        $this->withViewErrors(['email' => 'The <b>email</b> field is required.'])
            ->blade('<x-form::error name="email" />')
            ->assertSee('The &lt;b&gt;email&lt;/b&gt; field is required.', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_error(): void
    {
        $this->withViewErrors(['email' => 'The email field is required.'])
            ->blade('<x-form::error name="email" id="email-error" class="message" x-ref="error" />')
            ->assertSee('id="email-error"', false)
            ->assertSee('x-ref="error"', false)
            ->assertSee('fc:dark:scheme-dark message', false);
    }
}
