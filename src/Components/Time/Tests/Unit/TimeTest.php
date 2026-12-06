<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Time\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Time\View\Components\Time;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TimeTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Time($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new Time, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new Time('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new Time);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('start_time', $this->rendered(new Time('Start time'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('shift_start', $this->rendered(new Time('start', id: 'shift_start'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new Time, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Time($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Wake-up time', $this->rendered(new Time('alarm', title: 'Wake-up time'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Time, ['wire:model' => $model])['title']);
    }

    #[Test]
    #[DataProvider('emptyValues')]
    public function it_has_no_value_without_a_time(?string $value): void
    {
        $this->assertNull($this->rendered(new Time('alarm', value: $value))['value']);
    }

    #[Test]
    #[DataProvider('values')]
    public function it_turns_the_value_into_a_time(DateTimeInterface|string $value, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Time('alarm', value: $value))['value']);
    }

    #[Test]
    public function it_prefers_old_input_over_the_given_value(): void
    {
        $this->withOldInput(['alarm' => '07:15']);

        $this->assertSame('07:15', $this->rendered(new Time('alarm', value: '06:30'))['value']);
    }

    #[Test]
    #[DataProvider('missingOldInputs')]
    public function it_keeps_the_given_value_without_old_input_to_show(mixed $old): void
    {
        $this->withOldInput(['alarm' => $old]);

        $this->assertSame('06:30:00', $this->rendered(new Time('alarm', value: '06:30'))['value']);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Time('alarm'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Time('alarm', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new Time('alarm'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new Time('alarm', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new Time('alarm'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new Time('alarm', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new Time('alarm'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new Time('alarm', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Time('alarm', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Time('alarm', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new Time('alarm', showIcon: $given))->showIcon);
    }

    #[Test]
    public function it_shows_the_clock_icon_by_default(): void
    {
        $icon = (new Time('alarm'))->icon;

        $this->assertIsString($icon);
        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.time'), $icon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.time' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new Time('alarm'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new Time('alarm'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new Time('alarm', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new Time('alarm', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new Time('alarm', icon: $this->iconFile()))->icon);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['start_time', 'start_time'];
        yield 'kebab case' => ['start-time', 'start_time'];
        yield 'words' => ['Start time', 'start_time'];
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
        yield 'one word' => ['alarm', 'Alarm'];
        yield 'snake case' => ['start_time', 'Start Time'];
        yield 'kebab case' => ['start-time', 'Start Time'];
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
     * Values that hold no time.
     *
     * @return iterable<string, array{?string}>
     */
    public static function emptyValues(): iterable
    {
        yield 'none' => [null];
        yield 'empty' => [''];
    }

    /**
     * Values as given, with the time the input starts with.
     *
     * @return iterable<string, array{DateTimeInterface|string, string}>
     */
    public static function values(): iterable
    {
        yield 'hours and minutes' => ['18:30', '18:30:00'];
        yield 'seconds' => ['18:30:45', '18:30:45'];
        yield 'twelve hour clock' => ['6:30 pm', '18:30:00'];
        yield 'date and time' => ['2026-02-15 18:30:00', '18:30:00'];
        yield 'carbon' => [new Carbon('2026-02-15 18:30:00'), '18:30:00'];
        yield 'date time' => [new DateTimeImmutable('2026-02-15 18:30:00'), '18:30:00'];
    }

    /**
     * Old input the field cannot show as its value.
     *
     * @return iterable<string, array{mixed}>
     */
    public static function missingOldInputs(): iterable
    {
        yield 'emptied' => [null];
        yield 'list' => [['07:15']];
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
     * Image icons, with the image they render.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function images(): iterable
    {
        yield 'png' => ['/icons/clock.png', '<img src="/icons/clock.png" alt="">'];
        yield 'svg' => ['/icons/clock.svg', '<img src="/icons/clock.svg" alt="">'];
        yield 'escaped' => ['/icons/clock.png?size=24&theme="dark"', '<img src="/icons/clock.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }
}
