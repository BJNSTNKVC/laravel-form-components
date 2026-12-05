<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Password\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PasswordTest extends TestCase
{
    #[Test]
    public function it_renders_a_password_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSee('<label', false)
            ->assertSee('for="password"', false)
            ->assertSee('type="password"', false)
            ->assertSee('id="password"', false)
            ->assertSee('name="password"', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['password' => 'The password field is required.'])
            ->blade('<x-form::password name="password" />')
            ->assertSee('x-data="form_password"', false)
            ->assertSee('x-ref="input"', false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" class="login" autocomplete="current-password" wire:model="password" required />')
            ->assertSee('login"', false)
            ->assertSee('autocomplete="current-password"', false)
            ->assertSee('wire:model="password"', false)
            ->assertSee('required="required"', false);
    }

    #[Test]
    #[DataProvider('replacedAttributes')]
    public function it_lets_attributes_replace_its_own(string $attribute, string $default): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" '.$attribute.' />')
            ->assertSee($attribute, false)
            ->assertDontSee($default, false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['password' => 'The password field is required.'])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="password"'], false)
            ->assertSeeInOrder(['id="password-error"', 'The password field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::password name="password" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
    }

    #[Test]
    public function it_shows_the_title_as_its_placeholder(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="New password" />')
            ->assertSee('placeholder="New password"', false)
            ->assertSeeInOrder(['id="password-title"', 'New password'], false);
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :title="$title" />', ['title' => '<b>Password</b>'])
            ->assertSee('&lt;b&gt;Password&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :title="$title" />', ['title' => new HtmlString('<b>Password</b>')])
            ->assertSee('<b>Password</b>', false)
            ->assertSee('placeholder="Password"', false);
    }

    #[Test]
    public function it_fills_in_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" value="correct-horse" />')
            ->assertSee('value="correct-horse"', false);
    }

    #[Test]
    public function it_fills_in_old_input(): void
    {
        $this->withOldInput(['password' => 'battery-staple'])
            ->withViewErrors(['password' => 'The password field must be at least 8 characters.'])
            ->blade('<x-form::password name="password" value="correct-horse" />')
            ->assertSee('value="battery-staple"', false);
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :value="$value" />', ['value' => '"><script>'])
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_hides_the_placeholder_behind_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" label-type="floating" />')
            ->assertSee('fc:focus:placeholder:text-transparent');
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Password</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_while_typing_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_while_typing_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_renders_the_lock_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder(['aria-hidden="true"', config()->string('form_components.icons.password.icon')], false);
    }

    #[Test]
    public function it_renders_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons.password.icon' => '']);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_a_given_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false)
            ->assertDontSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" title="Password" icon="/icons/password.png" />')
            ->assertSee('<img src="/icons/password.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
    }

    #[Test]
    public function it_renders_the_visibility_toggle_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder(['x-ref="input"', 'x-ref="show"', 'x-ref="hide"'], false);
    }

    #[Test]
    public function it_hides_the_hide_button_until_toggled(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::password name="password" />');

        $this->assertMatchesRegularExpression('/x-ref="hide"\s+hidden/', $view);
        $this->assertDoesNotMatchRegularExpression('/x-ref="show"\s+hidden/', $view);
    }

    #[Test]
    public function it_names_the_visibility_toggles(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder([
                'type="button"',
                'aria-label="Show password"',
                'aria-controls="password"',
                'x-ref="show"',
                'type="button"',
                'aria-label="Hide password"',
                'aria-controls="password"',
                'x-ref="hide"',
            ], false);
    }

    #[Test]
    public function it_translates_the_visibility_toggle_names(): void
    {
        $this->translate('de', ['password.show' => 'Passwort anzeigen', 'password.hide' => 'Passwort verbergen']);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder(['aria-label="Passwort anzeigen"', 'aria-label="Passwort verbergen"'], false);
    }

    #[Test]
    #[DataProvider('hiddenToggles')]
    public function it_leaves_out_the_visibility_toggle_when_switched_off(string $attributes, bool $config): void
    {
        config(['form_components.password_visibility' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" '.$attributes.' />')
            ->assertDontSee('x-ref="show"', false)
            ->assertDontSee('x-ref="hide"', false);
    }

    #[Test]
    public function it_renders_the_visibility_toggle_when_switched_on(): void
    {
        config(['form_components.password_visibility' => false]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" password-visibility="true" />')
            ->assertSee('x-ref="show"', false);
    }

    #[Test]
    public function it_renders_image_visibility_icons(): void
    {
        config([
            'form_components.icons.password.show' => '/icons/show.png',
            'form_components.icons.password.hide' => '/icons/hide.png',
        ]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder([
                '<img src="/icons/show.png" alt="">',
                '<img src="/icons/hide.png" alt="">',
            ], false);
    }

    #[Test]
    public function it_inlines_svg_visibility_icon_files(): void
    {
        config([
            'form_components.image_formats' => ['.png'],
            'form_components.icons.password.show' => $this->iconFile(),
            'form_components.icons.password.hide' => $this->iconFile(),
        ]);

        $this->withViewErrors([])
            ->blade('<x-form::password name="password" />')
            ->assertSeeInOrder([$this->iconMarkup(), $this->iconMarkup()], false);
    }

    #[Test]
    #[DataProvider('paddings')]
    public function it_makes_room_for_the_icon_and_toggle(string $attributes, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::password name="password" '.$attributes.' />')
            ->assertSee($padding, false);
    }

    #[Test]
    public function it_leaves_no_room_without_an_icon_or_toggle(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::password name="password" show-icon="false" password-visibility="false" />');

        $this->assertDoesNotMatchRegularExpression('/fc:pr-/', $view);
    }

    /**
     * Attributes replacing the input's own, with the replaced one.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function replacedAttributes(): iterable
    {
        yield 'type' => ['type="text"', 'type="password"'];
        yield 'placeholder' => ['placeholder="At least 8 characters"', 'placeholder="Password"'];
    }

    /**
     * Label types, with the grid areas they lay out.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function labelTypes(): iterable
    {
        yield 'column' => ['column', "fc:[grid-template-areas:'title'_'input'_'error']"];
        yield 'row' => ['row', "fc:[grid-template-areas:'title_input'_'._error']"];
        yield 'floating' => ['floating', "fc:[grid-template-areas:'input'_'error']"];
    }

    /**
     * Attributes that render a border without a notch.
     *
     * @return iterable<string, array{string}>
     */
    public static function unnotchedBorders(): iterable
    {
        yield 'full border only' => ['border="full"'];
        yield 'floating title only' => ['label-type="floating"'];
    }

    /**
     * Border radii, with the class rounding the border.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function radii(): iterable
    {
        yield 'squared' => ['squared', 'fc:rounded-none'];
        yield 'rounded-s' => ['rounded-s', 'fc:rounded-small'];
        yield 'rounded' => ['rounded', 'fc:rounded-pill'];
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
     * Ways of leaving out the visibility toggle.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function hiddenToggles(): iterable
    {
        yield 'attribute' => ['password-visibility="false"', true];
        yield 'bound' => [':password-visibility="false"', true];
        yield 'config' => ['', false];
    }

    /**
     * Icons, toggles and borders, with the padding keeping the value clear.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function paddings(): iterable
    {
        yield 'icon and toggle, bottom' => ['border="bottom"', 'fc:pr-12'];
        yield 'icon and toggle, full' => ['border="full"', 'fc:pr-[70px]'];
        yield 'icon only, bottom' => ['border="bottom" password-visibility="false"', 'fc:pr-6'];
        yield 'icon only, full' => ['border="full" password-visibility="false"', 'fc:pr-10'];
        yield 'toggle only, bottom' => ['border="bottom" show-icon="false"', 'fc:pr-6'];
        yield 'toggle only, full' => ['border="full" show-icon="false"', 'fc:pr-10'];
    }
}
