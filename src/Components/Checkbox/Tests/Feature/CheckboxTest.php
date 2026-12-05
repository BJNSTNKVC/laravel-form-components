<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Checkbox\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class CheckboxTest extends TestCase
{
    #[Test]
    public function it_renders_a_checkbox(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertSee('<label', false)
            ->assertSee('for="remember"', false)
            ->assertSee('type="checkbox"', false)
            ->assertSee('id="remember"', false)
            ->assertSee('name="remember"', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['remember' => 'The remember field is required.'])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertSee('x-data="form_checkbox"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_checkbox(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" class="login-remember" value="yes" wire:model="remember" required />')
            ->assertSee('login-remember"', false)
            ->assertSee('value="yes"', false)
            ->assertSee('wire:model="remember"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['remember' => 'The remember field is required.'])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="remember"'], false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="remember-error"', false)
            ->assertSeeInOrder(['id="remember-error"', 'The remember field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::checkbox name="remember" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
        $this->assertStringNotContainsString('aria-invalid', $view);
        $this->assertStringNotContainsString('aria-describedby', $view);
    }

    #[Test]
    public function it_shows_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" title="Keep me signed in" />')
            ->assertSee('aria-labelledby="remember-title"', false)
            ->assertSeeInOrder(['id="remember-title"', 'Keep me signed in'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" :title="$title" />', ['title' => '<b>Remember</b>'])
            ->assertSee('&lt;b&gt;Remember&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" :title="$title" />', ['title' => new HtmlString('<b>Remember</b>')])
            ->assertSee('<b>Remember</b>', false);
    }

    #[Test]
    public function it_names_its_parts_after_a_given_id(): void
    {
        $this->withViewErrors(['remember' => 'The remember field is required.'])
            ->blade('<x-form::checkbox name="remember" id="login_remember" />')
            ->assertSee('for="login_remember"', false)
            ->assertSee('id="login_remember"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('id="login_remember-title"', false)
            ->assertSee('id="login_remember-error"', false);
    }

    #[Test]
    public function it_is_centred_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertSee("fc:mx-auto fc:[grid-template-areas:'title_input'_'error_error']", false)
            ->assertDontSee('fc:mr-auto');
    }

    #[Test]
    public function it_can_be_aligned_to_the_left(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" position="left" />')
            ->assertSee("fc:mr-auto fc:[grid-template-areas:'title_input_._error']", false)
            ->assertDontSee('fc:mx-auto');
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_toggling_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_toggling_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_toggling_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_a_switch_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />')
            ->assertSee('fc:sr-only')
            ->assertSee('role="switch"', false)
            ->assertSee('fc:grid-cols-[116px_38px]')
            ->assertSee('></i>', false);
    }

    #[Test]
    public function it_hides_the_drawn_switch_from_assistive_technology(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::checkbox name="remember" />');

        $this->assertMatchesRegularExpression('/<i\s+class="[^"]*"\s+aria-hidden="true"\s*><\/i>/', $view);
    }

    #[Test]
    #[DataProvider('plainSwitches')]
    public function it_renders_a_plain_checkbox_when_the_switch_is_off(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" '.$attributes.' />')
            ->assertSee('fc:size-4')
            ->assertSee('fc:grid-cols-[116px_16px]')
            ->assertDontSee('fc:sr-only')
            ->assertDontSee('role="', false)
            ->assertDontSee('></i>', false);
    }

    #[Test]
    public function it_renders_unchecked_by_default(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::checkbox name="remember" />');

        $this->assertDoesNotMatchRegularExpression('/\schecked\s/', $view);
    }

    #[Test]
    #[DataProvider('checks')]
    public function it_renders_checked(string $attributes): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::checkbox name="remember" '.$attributes.' />');

        $this->assertSame(1, preg_match_all('/\schecked\s/', $view));
        $this->assertMatchesRegularExpression('/name="remember"\s+checked\s/', $view);
    }

    #[Test]
    public function it_renders_checked_by_old_input(): void
    {
        $view = (string) $this->withOldInput(['remember' => 'on'])
            ->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" />');

        $this->assertMatchesRegularExpression('/name="remember"\s+checked\s/', $view);
    }

    #[Test]
    public function it_renders_unchecked_when_old_input_leaves_it_out(): void
    {
        $view = (string) $this->withOldInput(['email' => 'john@example.com'])
            ->withViewErrors([])
            ->blade('<x-form::checkbox name="remember" checked />');

        $this->assertDoesNotMatchRegularExpression('/\schecked\s/', $view);
    }

    /**
     * Ways of making errors disappear on input.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function interactiveSwitches(): iterable
    {
        yield 'attribute' => ['interactive="true"', false];
        yield 'config' => ['', true];
    }

    /**
     * Ways of turning the switch off.
     *
     * @return iterable<string, array{string}>
     */
    public static function plainSwitches(): iterable
    {
        yield 'attribute' => ['switch="false"'];
        yield 'bound' => [':switch="false"'];
    }

    /**
     * Ways of checking the checkbox.
     *
     * @return iterable<string, array{string}>
     */
    public static function checks(): iterable
    {
        yield 'bare attribute' => ['checked'];
        yield 'attribute' => ['checked="true"'];
        yield 'bound' => [':checked="true"'];
        yield 'echoed' => ['checked="{{ 2 + 2 === 4 }}"'];
    }
}
