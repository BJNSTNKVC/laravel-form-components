<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Button\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    #[Test]
    public function it_renders_a_submit_button(): void
    {
        $this->blade('<x-form::button name="save" />')
            ->assertSee('<button', false)
            ->assertSee('type="submit"', false)
            ->assertSee('Save', false)
            ->assertDontSee('<a', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_button(): void
    {
        $this->blade('<x-form::button name="save" class="wide" form="profile" aria-label="Save the profile" wire:click="save" disabled />')
            ->assertSee('wide"', false)
            ->assertSee('form="profile"', false)
            ->assertSee('aria-label="Save the profile"', false)
            ->assertSee('wire:click="save"', false)
            ->assertSee('disabled="disabled"', false);
    }

    #[Test]
    public function it_keeps_a_given_type(): void
    {
        $view = (string) $this->blade('<x-form::button name="preview" type="button" />');

        $this->assertStringContainsString('type="button"', $view);
        $this->assertStringNotContainsString('type="submit"', $view);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->blade('<x-form::button name="save_changes" />')
            ->assertSee('id="saveChanges"', false);
    }

    #[Test]
    public function it_renders_a_given_id(): void
    {
        $this->blade('<x-form::button name="save" id="publish" />')
            ->assertSee('id="publish"', false)
            ->assertDontSee('id="save"', false);
    }

    #[Test]
    public function it_leaves_out_the_id_without_a_name(): void
    {
        $this->blade('<x-form::button title="Save" />')
            ->assertDontSee('id=', false);
    }

    #[Test]
    public function it_shows_the_title_from_the_name(): void
    {
        $this->blade('<x-form::button name="save_changes" />')
            ->assertSeeInOrder(['<button', 'Save Changes', '</button>'], false);
    }

    #[Test]
    public function it_shows_a_given_title(): void
    {
        $this->blade('<x-form::button name="save" title="Save changes" />')
            ->assertSeeInOrder(['<button', 'Save changes', '</button>'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->blade('<x-form::button name="save" title="<b>Save</b>" />')
            ->assertSee('&lt;b&gt;Save&lt;/b&gt;', false)
            ->assertDontSee('<b>Save</b>', false);
    }

    #[Test]
    public function it_shows_its_content_instead_of_the_title(): void
    {
        $this->blade('<x-form::button name="publish"><strong>Save</strong> now</x-form::button>')
            ->assertSeeInOrder(['<button', '<strong>Save</strong> now', '</button>'], false)
            ->assertDontSee('Publish', false);
    }

    #[Test]
    public function it_renders_a_link(): void
    {
        $view = (string) $this->blade('<x-form::button name="login" link="/login" />');

        $this->assertStringContainsString('<a', $view);
        $this->assertStringContainsString('href="/login"', $view);
        $this->assertStringContainsString('id="login"', $view);
        $this->assertStringContainsString('Login', $view);
        $this->assertStringNotContainsString('<button', $view);
        $this->assertStringNotContainsString('type=', $view);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_link(): void
    {
        $this->blade('<x-form::button name="docs" link="https://example.com" target="_blank" rel="noopener" />')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener"', false);
    }

    #[Test]
    public function it_shows_its_content_inside_a_link(): void
    {
        $this->blade('<x-form::button link="/login"><em>Log in</em></x-form::button>')
            ->assertSeeInOrder(['<a', '<em>Log in</em>', '</a>'], false);
    }

    #[Test]
    public function it_escapes_the_link(): void
    {
        $this->blade('<x-form::button name="search" link="/search?q=forms&page=2" />')
            ->assertSee('href="/search?q=forms&amp;page=2"', false);
    }

    #[Test]
    public function it_rounds_the_corners_from_the_config_by_default(): void
    {
        $this->blade('<x-form::button name="save" />')
            ->assertSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_rounds_the_corners_from_a_changed_config(): void
    {
        config()->set('form_components.button_radius', 'squared');

        $this->blade('<x-form::button name="save" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_the_requested_corners(string $radius, string $class): void
    {
        $this->blade('<x-form::button name="save" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_the_corners_of_a_link(string $radius, string $class): void
    {
        $this->blade('<x-form::button name="login" link="/login" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    /**
     * Border radius choices with the class each one adds.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function radii(): iterable
    {
        yield 'squared' => ['squared', 'fc:rounded-none'];
        yield 'rounded-s' => ['rounded-s', 'fc:rounded-small'];
        yield 'rounded-m' => ['rounded-m', 'fc:rounded-medium'];
        yield 'rounded' => ['rounded', 'fc:rounded-pill'];
    }
}
