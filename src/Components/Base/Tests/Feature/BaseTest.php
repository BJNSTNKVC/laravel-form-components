<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Base\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class BaseTest extends TestCase
{
    #[Test]
    public function it_renders_a_form(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/login" />')
            ->assertSee('<form', false)
            ->assertSee('action="/login"', false)
            ->assertSee('method="POST"', false);
    }

    #[Test]
    public function it_renders_its_fields(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/login"><x-form::email name="email" /></x-form::base>')
            ->assertSee('type="email"', false)
            ->assertSee('name="email"', false);
    }

    #[Test]
    public function it_submits_to_the_current_url_without_an_action(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base />')
            ->assertDontSee('action=', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_form(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/avatar" id="avatar" class="avatar" enctype="multipart/form-data" />')
            ->assertSee('id="avatar"', false)
            ->assertSee('class="avatar"', false)
            ->assertSee('enctype="multipart/form-data"', false);
    }

    #[Test]
    public function it_leaves_out_an_id_it_was_not_given(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/login" />')
            ->assertDontSee('id=', false);
    }

    #[Test]
    public function it_sends_a_csrf_token_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/login" />')
            ->assertSee('name="_token"', false)
            ->assertDontSee('name="_method"', false);
    }

    #[Test]
    #[DataProvider('spoofedMethods')]
    public function it_spoofs_methods_browsers_do_not_support(string $method, string $spoofed): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/profile" method="'.$method.'" />')
            ->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('<input type="hidden" name="_method" value="'.$spoofed.'">', false);
    }

    #[Test]
    #[DataProvider('getMethods')]
    public function it_keeps_the_csrf_token_out_of_get_forms(string $method): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::base action="/search" method="'.$method.'" />')
            ->assertSee('method="GET"', false)
            ->assertDontSee('name="_token"', false)
            ->assertDontSee('name="_method"', false);
    }

    /**
     * Methods the form spoofs, with the value it sends.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function spoofedMethods(): iterable
    {
        yield 'put' => ['PUT', 'PUT'];
        yield 'patch' => ['PATCH', 'PATCH'];
        yield 'delete' => ['DELETE', 'DELETE'];
        yield 'lower case' => ['put', 'PUT'];
    }

    /**
     * The GET method written in different cases.
     *
     * @return iterable<string, array{string}>
     */
    public static function getMethods(): iterable
    {
        yield 'upper case' => ['GET'];
        yield 'lower case' => ['get'];
    }
}
