<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Checkbox\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Checkbox\View\Components\Checkbox;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class CheckboxTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Checkbox($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new Checkbox, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new Checkbox('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new Checkbox);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Checkbox($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Keep me signed in', $this->rendered(new Checkbox('remember', title: 'Keep me signed in'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Checkbox, ['wire:model' => $model])['title']);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('remember_me', $this->rendered(new Checkbox('Remember me'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('login_remember', $this->rendered(new Checkbox('remember', id: 'login_remember'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new Checkbox, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    public function it_takes_the_position_from_the_config(): void
    {
        config(['form_components.position' => 'left']);

        $this->assertSame('left', (new Checkbox('remember'))->position);
    }

    #[Test]
    public function it_prefers_a_given_position(): void
    {
        config(['form_components.position' => 'left']);

        $this->assertSame('center', (new Checkbox('remember', position: 'center'))->position);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Checkbox('remember'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Checkbox('remember', label: 'mb-6'))->label);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Checkbox('remember', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Checkbox('remember', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_switch_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.switch' => $config]);

        $this->assertSame($expected, (new Checkbox('remember', switch: $given))->switch);
    }

    #[Test]
    public function it_is_unchecked_by_default(): void
    {
        $this->assertFalse($this->rendered(new Checkbox('remember'))['checked']);
    }

    #[Test]
    #[DataProvider('checks')]
    public function it_reads_the_checked_state(bool|string $given, bool $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Checkbox('remember', checked: $given))['checked']);
    }

    #[Test]
    public function it_is_checked_by_old_input(): void
    {
        $this->withOldInput(['remember' => 'on']);

        $this->assertTrue($this->rendered(new Checkbox('remember'))['checked']);
    }

    #[Test]
    public function it_stays_unchecked_when_old_input_leaves_it_out(): void
    {
        $this->withOldInput(['email' => 'john@example.com']);

        $this->assertFalse($this->rendered(new Checkbox('remember', checked: true))['checked']);
    }

    #[Test]
    public function it_keeps_the_checked_state_without_old_input(): void
    {
        $this->withOldInput([]);

        $this->assertTrue($this->rendered(new Checkbox('remember', checked: true))['checked']);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['remember_me', 'remember_me'];
        yield 'kebab case' => ['remember-me', 'remember_me'];
        yield 'words' => ['Remember me', 'remember_me'];
    }

    /**
     * wire:model attributes, with and without modifiers.
     *
     * @return iterable<string, array{string}>
     */
    public static function models(): iterable
    {
        yield 'plain' => ['wire:model'];
        yield 'live' => ['wire:model.live'];
        yield 'debounced' => ['wire:model.live.debounce.500ms'];
    }

    /**
     * Names as written, with the title taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function titles(): iterable
    {
        yield 'one word' => ['remember', 'Remember'];
        yield 'snake case' => ['remember_me', 'Remember Me'];
        yield 'kebab case' => ['remember-me', 'Remember Me'];
    }

    /**
     * Bound properties, with the title taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function modelTitles(): iterable
    {
        yield 'property' => ['email', 'Email'];
        yield 'camel case' => ['firstName', 'First Name'];
        yield 'form object' => ['profile.firstName', 'First Name'];
        yield 'array item' => ['items.0.name', 'Name'];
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
