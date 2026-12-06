<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Password\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Password\View\Components\Password;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PasswordTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Password($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new Password, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new Password('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new Password);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('new_password', $this->rendered(new Password('New password'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('account_password', $this->rendered(new Password('password', id: 'account_password'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new Password, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Password($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Your password', $this->rendered(new Password('password', title: 'Your password'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Password, ['wire:model' => $model])['title']);
    }

    #[Test]
    public function it_has_no_value_by_default(): void
    {
        $this->assertNull($this->rendered(new Password('password'))['value']);
    }

    #[Test]
    public function it_keeps_a_given_value(): void
    {
        $this->assertSame('correct-horse', $this->rendered(new Password('password', value: 'correct-horse'))['value']);
    }

    #[Test]
    #[DataProvider('oldInputs')]
    public function it_prefers_old_input_over_the_given_value(string $old): void
    {
        $this->withOldInput(['password' => $old]);

        $this->assertSame($old, $this->rendered(new Password('password', value: 'correct-horse'))['value']);
    }

    #[Test]
    #[DataProvider('missingOldInputs')]
    public function it_keeps_the_given_value_without_old_input_to_show(mixed $old): void
    {
        $this->withOldInput(['password' => $old]);

        $this->assertSame('correct-horse', $this->rendered(new Password('password', value: 'correct-horse'))['value']);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Password('password'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Password('password', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new Password('password'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new Password('password', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new Password('password'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new Password('password', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new Password('password'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new Password('password', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Password('password', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Password('password', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new Password('password', showIcon: $given))->showIcon);
    }

    #[Test]
    public function it_shows_the_lock_icon_by_default(): void
    {
        $icon = (new Password('password'))->icon;

        $this->assertIsString($icon);
        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.password.icon'), $icon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.password.icon' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new Password('password'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new Password('password'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new Password('password', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new Password('password', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new Password('password', icon: $this->iconFile()))->icon);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_password_visibility_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.password_visibility' => $config]);

        $this->assertSame($expected, (new Password('password', passwordVisibility: $given))->passwordVisibility);
    }

    #[Test]
    public function it_shows_the_eye_icons_by_default(): void
    {
        $password = new Password('password');

        $this->assertStringStartsWith('<svg', $password->showPasswordIcon);
        $this->assertSame(config('form_components.icons.password.show'), $password->showPasswordIcon);
        $this->assertStringStartsWith('<svg', $password->hidePasswordIcon);
        $this->assertSame(config('form_components.icons.password.hide'), $password->hidePasswordIcon);
    }

    #[Test]
    public function it_takes_the_visibility_icons_from_the_config(): void
    {
        config([
            'form_components.icons.password.show' => '<svg>show</svg>',
            'form_components.icons.password.hide' => '<svg>hide</svg>',
        ]);

        $password = new Password('password');

        $this->assertSame('<svg>show</svg>', $password->showPasswordIcon);
        $this->assertSame('<svg>hide</svg>', $password->hidePasswordIcon);
    }

    #[Test]
    public function it_shows_image_visibility_icons_as_images(): void
    {
        config([
            'form_components.icons.password.show' => '/icons/show.png',
            'form_components.icons.password.hide' => '/icons/hide.png',
        ]);

        $password = new Password('password');

        $this->assertSame('<img src="/icons/show.png" alt="">', $password->showPasswordIcon);
        $this->assertSame('<img src="/icons/hide.png" alt="">', $password->hidePasswordIcon);
    }

    #[Test]
    public function it_inlines_svg_visibility_icon_files_when_svg_is_not_an_image_format(): void
    {
        config([
            'form_components.image_formats' => ['.png'],
            'form_components.icons.password.show' => $this->iconFile(),
            'form_components.icons.password.hide' => $this->iconFile(),
        ]);

        $password = new Password('password');

        $this->assertSame((string) file_get_contents($this->iconFile()), $password->showPasswordIcon);
        $this->assertSame((string) file_get_contents($this->iconFile()), $password->hidePasswordIcon);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['new_password', 'new_password'];
        yield 'kebab case' => ['new-password', 'new_password'];
        yield 'words' => ['New password', 'new_password'];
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
        yield 'one word' => ['password', 'Password'];
        yield 'snake case' => ['new_password', 'New Password'];
        yield 'kebab case' => ['new-password', 'New Password'];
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
     * Old input the field shows instead of its value.
     *
     * @return iterable<string, array{string}>
     */
    public static function oldInputs(): iterable
    {
        yield 'password' => ['battery-staple'];
        yield 'zero' => ['0'];
    }

    /**
     * Old input the field cannot show as its value.
     *
     * @return iterable<string, array{mixed}>
     */
    public static function missingOldInputs(): iterable
    {
        yield 'emptied' => [null];
        yield 'list' => [['battery-staple']];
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
        yield 'png' => ['/icons/password.png', '<img src="/icons/password.png" alt="">'];
        yield 'svg' => ['/icons/password.svg', '<img src="/icons/password.svg" alt="">'];
        yield 'escaped' => ['/icons/password.png?size=24&theme="dark"', '<img src="/icons/password.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }
}
