<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Radio\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Radio\View\Components\Radio;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class RadioTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Radio($name))->name);
    }

    #[Test]
    public function it_has_no_value_by_default(): void
    {
        $this->assertNull((new Radio('plan'))->value);
    }

    #[Test]
    public function it_keeps_a_given_value(): void
    {
        $this->assertSame('Pro Plan', (new Radio('plan', value: 'Pro Plan'))->value);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Radio($name))->title);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_value(string $value, string $expected): void
    {
        $this->assertSame($expected, (new Radio('plan', value: $value))->title);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Monthly billing', (new Radio('billing', value: 'monthly', title: 'Monthly billing'))->title);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('billing_plan', (new Radio('Billing plan'))->id);
    }

    #[Test]
    public function it_takes_its_id_from_the_name_and_value(): void
    {
        $this->assertSame('billing_plan_pro_yearly', (new Radio('Billing plan', value: 'Pro Yearly'))->id);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('signup_plan', (new Radio('plan', value: 'pro', id: 'signup_plan'))->id);
    }

    #[Test]
    public function it_takes_the_position_from_the_config(): void
    {
        config(['form_components.position' => 'left']);

        $this->assertSame('left', (new Radio('plan'))->position);
    }

    #[Test]
    public function it_prefers_a_given_position(): void
    {
        config(['form_components.position' => 'left']);

        $this->assertSame('center', (new Radio('plan', position: 'center'))->position);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Radio('plan'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Radio('plan', label: 'mb-6'))->label);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Radio('plan', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Radio('plan', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_switch_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.switch' => $config]);

        $this->assertSame($expected, (new Radio('plan', switch: $given))->switch);
    }

    #[Test]
    public function it_is_unchecked_by_default(): void
    {
        $this->assertFalse((new Radio('plan'))->checked);
    }

    #[Test]
    #[DataProvider('checks')]
    public function it_reads_the_checked_state(bool|string $given, bool $expected): void
    {
        $this->assertSame($expected, (new Radio('plan', checked: $given))->checked);
    }

    #[Test]
    public function it_is_checked_by_old_input_matching_its_value(): void
    {
        $this->withOldInput(['plan' => 'pro']);

        $this->assertTrue((new Radio('plan', value: 'pro'))->checked);
        $this->assertFalse((new Radio('plan', value: 'basic', checked: true))->checked);
    }

    #[Test]
    public function it_is_checked_by_old_input_without_a_value(): void
    {
        $this->withOldInput(['plan' => 'on']);

        $this->assertTrue((new Radio('plan'))->checked);
    }

    #[Test]
    public function it_stays_unchecked_when_old_input_leaves_it_out(): void
    {
        $this->withOldInput(['email' => 'john@example.com']);

        $this->assertFalse((new Radio('plan', value: 'pro', checked: true))->checked);
    }

    #[Test]
    public function it_keeps_the_checked_state_without_old_input(): void
    {
        $this->withOldInput([]);

        $this->assertTrue((new Radio('plan', value: 'pro', checked: true))->checked);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['billing_plan', 'billing_plan'];
        yield 'kebab case' => ['billing-plan', 'billing_plan'];
        yield 'words' => ['Billing plan', 'billing_plan'];
    }

    /**
     * Names or values as written, with the title taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function titles(): iterable
    {
        yield 'one word' => ['plan', 'Plan'];
        yield 'snake case' => ['billing_plan', 'Billing Plan'];
        yield 'kebab case' => ['billing-plan', 'Billing Plan'];
    }

    /**
     * A switch as given and configured, with its resulting state.
     *
     * @return iterable<string, array{bool|string|null, bool, bool}>
     */
    public static function switches(): iterable
    {
        yield 'attribute on' => ['true', false, true];
        yield 'attribute off' => ['false', true, false];
        yield 'bound on' => [true, false, true];
        yield 'bound off' => [false, true, false];
        yield 'config on' => [null, true, true];
        yield 'config off' => [null, false, false];
    }

    /**
     * Checked states as given, with the state they set.
     *
     * @return iterable<string, array{bool|string, bool}>
     */
    public static function checks(): iterable
    {
        yield 'attribute on' => ['true', true];
        yield 'attribute off' => ['false', false];
        yield 'bound on' => [true, true];
        yield 'bound off' => [false, false];
        yield 'echoed on' => ['1', true];
        yield 'echoed off' => ['', false];
    }
}
