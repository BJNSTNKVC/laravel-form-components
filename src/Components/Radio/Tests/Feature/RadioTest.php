<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Radio\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class RadioTest extends TestCase
{
    #[Test]
    public function it_renders_a_radio(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" />')
            ->assertSee('<label', false)
            ->assertSee('for="plan"', false)
            ->assertSee('type="radio"', false)
            ->assertSee('id="plan"', false)
            ->assertSee('name="plan"', false)
            ->assertDontSee('value="', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['plan' => 'The plan field is required.'])
            ->blade('<x-form::radio name="plan" />')
            ->assertSee('x-data="form_radio"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_radio(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" class="signup-plan" wire:model="plan" required />')
            ->assertSee('signup-plan"', false)
            ->assertSee('wire:model="plan"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['plan' => 'The plan field is required.'])
            ->blade('<x-form::radio name="plan" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="plan"'], false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="plan-error"', false)
            ->assertSeeInOrder(['id="plan-error"', 'The plan field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::radio name="plan" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
        $this->assertStringNotContainsString('aria-invalid', $view);
        $this->assertStringNotContainsString('aria-describedby', $view);
    }

    #[Test]
    public function it_submits_its_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" value="pro" />')
            ->assertSee('name="plan"', false)
            ->assertSee('value="pro"', false);
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" :value="$value" />', ['value' => '"><b>pro</b>'])
            ->assertSee('value="&quot;&gt;&lt;b&gt;pro&lt;/b&gt;"', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_names_its_parts_after_the_name_and_value(): void
    {
        $this->withViewErrors(['plan' => 'The plan field is required.'])
            ->blade('<x-form::radio name="plan" value="pro" />')
            ->assertSee('for="plan_pro"', false)
            ->assertSee('id="plan_pro"', false)
            ->assertSee('id="plan_pro-title"', false)
            ->assertSee('id="plan_pro-error"', false)
            ->assertSeeInOrder(['id="plan_pro-title"', 'Pro'], false);
    }

    #[Test]
    public function it_renders_a_group_of_options(): void
    {
        $view = (string) $this->withViewErrors([])->blade(<<<'BLADE'
            <x-form::radio name="plan" value="basic" />
            <x-form::radio name="plan" value="pro" />
            BLADE);

        $this->assertSame(2, substr_count($view, 'name="plan"'));
        $this->assertStringContainsString('id="plan_basic"', $view);
        $this->assertStringContainsString('id="plan_pro"', $view);
    }

    #[Test]
    public function it_shows_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" title="Pro plan" />')
            ->assertSee('aria-labelledby="plan-title"', false)
            ->assertSeeInOrder(['id="plan-title"', 'Pro plan'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" :title="$title" />', ['title' => '<b>Pro</b>'])
            ->assertSee('&lt;b&gt;Pro&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" :title="$title" />', ['title' => new HtmlString('<b>Pro</b>')])
            ->assertSee('<b>Pro</b>', false);
    }

    #[Test]
    public function it_names_its_parts_after_a_given_id(): void
    {
        $this->withViewErrors(['plan' => 'The plan field is required.'])
            ->blade('<x-form::radio name="plan" value="pro" id="signup_plan" />')
            ->assertSee('for="signup_plan"', false)
            ->assertSee('id="signup_plan"', false)
            ->assertSee('name="plan"', false)
            ->assertSee('id="signup_plan-title"', false)
            ->assertSee('id="signup_plan-error"', false);
    }

    #[Test]
    public function it_is_centred_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" />')
            ->assertSee("fc:mx-auto fc:[grid-template-areas:'title_input'_'error_error']", false)
            ->assertDontSee('fc:mr-auto');
    }

    #[Test]
    public function it_can_be_aligned_to_the_left(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" position="left" />')
            ->assertSee("fc:mr-auto fc:[grid-template-areas:'title_input_._error']", false)
            ->assertDontSee('fc:mx-auto');
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_once_chosen_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_once_chosen_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_once_chosen_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_a_switch_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" />')
            ->assertSee('fc:sr-only')
            ->assertSee('fc:grid-cols-[116px_38px]')
            ->assertDontSee('role="', false)
            ->assertSee('></i>', false);
    }

    #[Test]
    public function it_hides_the_drawn_switch_from_assistive_technology(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::radio name="plan" />');

        $this->assertMatchesRegularExpression('/<i\s+class="[^"]*"\s+aria-hidden="true"\s*><\/i>/', $view);
    }

    #[Test]
    #[DataProvider('plainSwitches')]
    public function it_renders_a_plain_radio_when_the_switch_is_off(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::radio name="plan" '.$attributes.' />')
            ->assertSee('fc:size-4')
            ->assertSee('fc:grid-cols-[116px_16px]')
            ->assertDontSee('fc:sr-only')
            ->assertDontSee('role="', false)
            ->assertDontSee('></i>', false);
    }

    #[Test]
    public function it_renders_unchecked_by_default(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::radio name="plan" />');

        $this->assertDoesNotMatchRegularExpression('/\schecked\s/', $view);
    }

    #[Test]
    #[DataProvider('checks')]
    public function it_renders_checked(string $attributes): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::radio name="plan" value="pro" '.$attributes.' />');

        $this->assertSame(1, preg_match_all('/\schecked\s/', $view));
        $this->assertMatchesRegularExpression('/value="pro"\s+checked\s/', $view);
    }

    #[Test]
    public function it_renders_the_option_chosen_by_old_input_checked(): void
    {
        $view = (string) $this->withOldInput(['plan' => 'pro'])
            ->withViewErrors([])
            ->blade(<<<'BLADE'
                <x-form::radio name="plan" value="basic" checked />
                <x-form::radio name="plan" value="pro" />
                BLADE);

        $this->assertSame(1, preg_match_all('/\schecked\s/', $view));
        $this->assertMatchesRegularExpression('/value="pro"\s+checked\s/', $view);
    }

    #[Test]
    public function it_renders_unchecked_when_old_input_leaves_it_out(): void
    {
        $view = (string) $this->withOldInput(['email' => 'john@example.com'])
            ->withViewErrors([])
            ->blade('<x-form::radio name="plan" value="pro" checked />');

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
     * Ways of checking the radio.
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
