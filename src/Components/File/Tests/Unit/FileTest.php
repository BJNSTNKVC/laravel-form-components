<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\File\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\File\View\Components\File;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FileTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new File($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new File, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new File('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new File);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('profile_photo', $this->rendered(new File('Profile photo'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('cover_photo', $this->rendered(new File('photo', id: 'cover_photo'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new File, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new File($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Your photo', $this->rendered(new File('photo', title: 'Your photo'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new File, ['wire:model' => $model])['title']);
    }

    #[Test]
    public function it_has_no_value_by_default(): void
    {
        $this->assertNull($this->rendered(new File('photo'))['value']);
    }

    #[Test]
    public function it_keeps_a_given_value(): void
    {
        $this->assertSame('photo.png', $this->rendered(new File('photo', value: 'photo.png'))['value']);
    }

    #[Test]
    public function it_ignores_old_input(): void
    {
        $this->withOldInput(['photo' => 'other.png']);

        $this->assertSame('photo.png', $this->rendered(new File('photo', value: 'photo.png'))['value']);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new File('photo'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new File('photo', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new File('photo'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new File('photo', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new File('photo'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new File('photo', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new File('photo'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new File('photo', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new File('photo', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new File('photo', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new File('photo', showIcon: $given))->showIcon);
    }

    #[Test]
    public function it_shows_the_upload_icon_by_default(): void
    {
        $icon = (new File('photo'))->icon;

        $this->assertIsString($icon);
        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.file'), $icon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.file' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new File('photo'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new File('photo'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new File('photo', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new File('photo', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new File('photo', icon: $this->iconFile()))->icon);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['profile_photo', 'profile_photo'];
        yield 'kebab case' => ['profile-photo', 'profile_photo'];
        yield 'words' => ['Profile photo', 'profile_photo'];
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
        yield 'one word' => ['photo', 'Photo'];
        yield 'snake case' => ['profile_photo', 'Profile Photo'];
        yield 'kebab case' => ['profile-photo', 'Profile Photo'];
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
     * Image icons, with the image they render.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function images(): iterable
    {
        yield 'png' => ['/icons/photo.png', '<img src="/icons/photo.png" alt="">'];
        yield 'svg' => ['/icons/photo.svg', '<img src="/icons/photo.svg" alt="">'];
        yield 'escaped' => ['/icons/photo.png?size=24&theme="dark"', '<img src="/icons/photo.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }
}
