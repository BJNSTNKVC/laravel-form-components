<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\DateTime\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\DateTime\View\Components\DateTime;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class DateTimeTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new DateTime($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new DateTime, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new DateTime('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new DateTime);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('starts_at', $this->rendered(new DateTime('Starts at'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('event_start', $this->rendered(new DateTime('starts_at', id: 'event_start'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new DateTime, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new DateTime($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Submission deadline', $this->rendered(new DateTime('deadline', title: 'Submission deadline'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new DateTime, ['wire:model' => $model])['title']);
    }

    #[Test]
    #[DataProvider('emptyValues')]
    public function it_has_no_value_without_a_date_and_time(?string $value): void
    {
        $this->assertNull($this->rendered(new DateTime('deadline', value: $value))['value']);
    }

    #[Test]
    #[DataProvider('values')]
    public function it_turns_the_value_into_a_local_date_and_time(DateTimeInterface|string $value, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new DateTime('deadline', value: $value))['value']);
    }

    #[Test]
    public function it_prefers_old_input_over_the_given_value(): void
    {
        $this->withOldInput(['deadline' => '2026-03-01T09:00']);

        $this->assertSame('2026-03-01T09:00', $this->rendered(new DateTime('deadline', value: '2026-02-15 18:30'))['value']);
    }

    #[Test]
    #[DataProvider('missingOldInputs')]
    public function it_keeps_the_given_value_without_old_input_to_show(mixed $old): void
    {
        $this->withOldInput(['deadline' => $old]);

        $this->assertSame('2026-02-15T18:30:00', $this->rendered(new DateTime('deadline', value: '2026-02-15 18:30'))['value']);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new DateTime('deadline'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new DateTime('deadline', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new DateTime('deadline'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new DateTime('deadline', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new DateTime('deadline'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new DateTime('deadline', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new DateTime('deadline'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new DateTime('deadline', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new DateTime('deadline', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new DateTime('deadline', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new DateTime('deadline', showIcon: $given))->showIcon);
    }

    #[Test]
    public function it_shows_the_calendar_icon_by_default(): void
    {
        $icon = (new DateTime('deadline'))->icon;

        $this->assertIsString($icon);
        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.date-time'), $icon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.date-time' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new DateTime('deadline'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new DateTime('deadline'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new DateTime('deadline', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new DateTime('deadline', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new DateTime('deadline', icon: $this->iconFile()))->icon);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['starts_at', 'starts_at'];
        yield 'kebab case' => ['starts-at', 'starts_at'];
        yield 'words' => ['Starts at', 'starts_at'];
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
        yield 'one word' => ['deadline', 'Deadline'];
        yield 'snake case' => ['starts_at', 'Starts At'];
        yield 'kebab case' => ['starts-at', 'Starts At'];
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
     * Values that hold no date and time.
     *
     * @return iterable<string, array{?string}>
     */
    public static function emptyValues(): iterable
    {
        yield 'none' => [null];
        yield 'empty' => [''];
    }

    /**
     * Values as given, with what the input starts with.
     *
     * @return iterable<string, array{DateTimeInterface|string, string}>
     */
    public static function values(): iterable
    {
        yield 'date and time' => ['2026-02-15 18:30', '2026-02-15T18:30:00'];
        yield 'seconds' => ['2026-02-15 18:30:45', '2026-02-15T18:30:45'];
        yield 'local' => ['2026-02-15T18:30', '2026-02-15T18:30:00'];
        yield 'date only' => ['2026-02-15', '2026-02-15T00:00:00'];
        yield 'written out' => ['15 February 2026 6:30 pm', '2026-02-15T18:30:00'];
        yield 'carbon' => [new Carbon('2026-02-15 18:30:00'), '2026-02-15T18:30:00'];
        yield 'date time' => [new DateTimeImmutable('2026-02-15 18:30:00'), '2026-02-15T18:30:00'];
    }

    /**
     * Old input the field cannot show as its value.
     *
     * @return iterable<string, array{mixed}>
     */
    public static function missingOldInputs(): iterable
    {
        yield 'emptied' => [null];
        yield 'list' => [['2026-03-01T09:00']];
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
        yield 'png' => ['/icons/calendar.png', '<img src="/icons/calendar.png" alt="">'];
        yield 'svg' => ['/icons/calendar.svg', '<img src="/icons/calendar.svg" alt="">'];
        yield 'escaped' => ['/icons/calendar.png?size=24&theme="dark"', '<img src="/icons/calendar.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }
}
