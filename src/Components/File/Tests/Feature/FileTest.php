<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\File\Tests\Feature;

use Bjnstnkvc\FormComponents\Tests\TestCase;
use Illuminate\Support\HtmlString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FileTest extends TestCase
{
    #[Test]
    public function it_renders_a_file_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSee('<label', false)
            ->assertSee('for="photo"', false)
            ->assertSee('type="file"', false)
            ->assertSee('id="photo"', false)
            ->assertSee('name="photo"', false);
    }

    #[Test]
    public function it_runs_on_alpine(): void
    {
        $this->withViewErrors(['photo' => 'The photo field is required.'])
            ->blade('<x-form::file name="photo" />')
            ->assertSee('x-data="form_file"', false)
            ->assertSeeInOrder(['x-ref="input"', 'x-ref="holder"'], false)
            ->assertSee('x-ref="error"', false);
    }

    #[Test]
    public function it_passes_other_attributes_to_the_file_input(): void
    {
        $view = (string) $this->withViewErrors([])->blade(
            '<x-form::file name="photo" accept="image/*" capture="user" wire:model="photo" required />',
        );

        $this->assertMatchesRegularExpression('/<input[^>]*accept="image\/\*"[^>]*type="file"/s', $view);
        $this->assertSame(1, substr_count($view, 'accept="image/*"'));
        $this->assertSame(1, substr_count($view, 'capture="user"'));
        $this->assertSame(1, substr_count($view, 'wire:model="photo"'));
        $this->assertSame(1, substr_count($view, 'required="required"'));
    }

    #[Test]
    public function it_passes_classes_to_the_text_showing_the_chosen_files(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::file name="photo" class="avatar" />');

        $this->assertMatchesRegularExpression('/<input[^>]*avatar"[^>]*type="text"/s', $view);
        $this->assertSame(1, substr_count($view, 'avatar"'));
    }

    #[Test]
    public function it_submits_several_files_as_an_array(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photos" multiple />')
            ->assertSee('name="photos[]"', false)
            ->assertSee('multiple="multiple"', false);
    }

    #[Test]
    public function it_covers_the_field_with_the_file_input(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSee('fc:absolute fc:inset-0 fc:size-full fc:m-0 fc:p-0 fc:opacity-0');
    }

    #[Test]
    public function it_outlines_the_field_while_the_file_input_has_keyboard_focus(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSeeInOrder(['fc:peer/file', 'fc:peer-focus-visible/file:outline-2'], false);
    }

    #[Test]
    public function it_hides_the_chosen_files_from_assistive_technology(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::file name="photo" />');

        $this->assertMatchesRegularExpression('/type="text"\s+value=""\s+tabindex="-1"\s+aria-hidden="true"\s+x-ref="holder"/', $view);
    }

    #[Test]
    public function it_passes_the_text_counting_chosen_files_to_alpine(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSeeInOrder(['x-data="form_file"', 'data-chosen=":count files"'], false);
    }

    #[Test]
    public function it_translates_the_text_counting_chosen_files(): void
    {
        $this->translate('de', ['file.chosen' => ':count Dateien']);

        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSee('data-chosen=":count Dateien"', false);
    }

    #[Test]
    public function it_marks_the_field_invalid_with_its_error(): void
    {
        $this->withViewErrors(['photo' => 'The photo field is required.'])
            ->blade('<x-form::file name="photo" />')
            ->assertSeeInOrder(['<label', 'invalid', 'for="photo"'], false)
            ->assertSeeInOrder(['type="file"', 'aria-invalid="true"', 'aria-describedby="photo-error"'], false)
            ->assertSeeInOrder(['id="photo-error"', 'The photo field is required.'], false);
    }

    #[Test]
    public function it_leaves_a_valid_field_unmarked(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::file name="photo" />');

        $this->assertDoesNotMatchRegularExpression('/<label[^>]*\sinvalid\s/', $view);
        $this->assertStringNotContainsString('aria-invalid', $view);
    }

    #[Test]
    public function it_shows_the_title_as_its_placeholder(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" title="Profile photo" />')
            ->assertSee('placeholder="Profile photo"', false)
            ->assertSeeInOrder(['id="photo-title"', 'Profile photo'], false);
    }

    #[Test]
    public function it_lets_a_placeholder_replace_the_title(): void
    {
        $view = (string) $this->withViewErrors([])->blade(
            '<x-form::file name="photo" title="Photo" placeholder="Choose a picture" />',
        );

        $this->assertMatchesRegularExpression('/placeholder="Choose a picture"[^>]*type="text"/s', $view);
        $this->assertSame(1, substr_count($view, 'placeholder='));
    }

    #[Test]
    public function it_escapes_the_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" :title="$title" />', ['title' => '<b>Photo</b>'])
            ->assertSee('&lt;b&gt;Photo&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_keeps_markup_in_an_html_string_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" :title="$title" />', ['title' => new HtmlString('<b>Photo</b>')])
            ->assertSee('<b>Photo</b>', false)
            ->assertSee('placeholder="Photo"', false);
    }

    #[Test]
    public function it_shows_the_value_until_a_file_is_chosen(): void
    {
        $view = (string) $this->withViewErrors([])->blade('<x-form::file name="photo" value="photo.png" />');

        $this->assertMatchesRegularExpression('/type="text"\s+value="photo.png"/', $view);
        $this->assertSame(1, substr_count($view, 'value='));
    }

    #[Test]
    public function it_escapes_the_value(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" :value="$value" />', ['value' => '"><script>'])
            ->assertSee('value="&quot;&gt;&lt;script&gt;"', false);
    }

    #[Test]
    public function it_adds_classes_to_the_label(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" label="mb-6" />')
            ->assertSee('fc:dark:scheme-dark', false)
            ->assertSee('mb-6', false);
    }

    #[Test]
    #[DataProvider('labelTypes')]
    public function it_places_the_title_by_label_type(string $labelType, string $areas): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" label-type="'.$labelType.'" />')
            ->assertSee($areas, false);
    }

    #[Test]
    public function it_renders_a_bottom_border_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSee('fc:border-b-2')
            ->assertDontSee('fc:border-2');
    }

    #[Test]
    public function it_renders_a_full_border(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" border="full" />')
            ->assertSee('fc:border-2')
            ->assertDontSee('fc:border-b-2');
    }

    #[Test]
    public function it_notches_the_border_for_a_floating_title(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" title="Photo" label-type="floating" border="full" />')
            ->assertSee('<fieldset', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSeeInOrder(['<legend>', '<span class="fc:px-2">Photo</span>', '</legend>'], false);
    }

    #[Test]
    #[DataProvider('unnotchedBorders')]
    public function it_does_not_notch_a_border_without_a_floating_title(string $attributes): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" '.$attributes.' />')
            ->assertDontSee('<fieldset', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_rounds_a_full_border(string $radius, string $class): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" border="full" border-radius="'.$radius.'" />')
            ->assertSee($class, false);
    }

    #[Test]
    public function it_keeps_a_bottom_border_square(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" border="bottom" border-radius="rounded" />')
            ->assertSee('fc:rounded-none', false)
            ->assertDontSee('fc:rounded-pill', false);
    }

    #[Test]
    public function it_leaves_the_title_colour_alone_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertDontSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_colours_the_title_of_an_invalid_field(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" invalidated-title="true" />')
            ->assertSee('fc:group-[[invalid]]:text-danger', false);
    }

    #[Test]
    public function it_keeps_errors_once_a_file_is_chosen_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    #[DataProvider('interactiveSwitches')]
    public function it_hides_errors_once_a_file_is_chosen_when_interactive(string $attributes, bool $config): void
    {
        config(['form_components.interactive' => $config]);

        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" '.$attributes.' />')
            ->assertSee('data-interactive', false);
    }

    #[Test]
    public function it_keeps_errors_once_a_file_is_chosen_when_switched_off(): void
    {
        config(['form_components.interactive' => true]);

        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" :interactive="false" />')
            ->assertDontSee('data-interactive', false);
    }

    #[Test]
    public function it_shows_the_upload_icon_by_default(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" />')
            ->assertSee(config()->string('form_components.icons.file'), false)
            ->assertSee('fc:pr-6', false);
    }

    #[Test]
    #[DataProvider('iconPaddings')]
    public function it_makes_room_for_the_icon(string $border, string $padding): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" border="'.$border.'" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertSee($padding, false)
            ->assertSeeInOrder(['aria-hidden="true"', '<svg></svg>'], false);
    }

    #[Test]
    public function it_hides_the_icon_when_switched_off(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" show-icon="false" :icon="$icon" />', ['icon' => '<svg></svg>'])
            ->assertDontSee('<svg></svg>', false)
            ->assertDontSee('fc:pr-6', false);
    }

    #[Test]
    public function it_renders_an_image_icon(): void
    {
        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" icon="/icons/photo.png" />')
            ->assertSee('<img src="/icons/photo.png" alt="">', false);
    }

    #[Test]
    public function it_inlines_an_svg_icon_file(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->withViewErrors([])
            ->blade('<x-form::file name="photo" :icon="$icon" />', ['icon' => $this->iconFile()])
            ->assertSee($this->iconMarkup(), false);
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
     * Ways of making errors disappear once a file is chosen.
     *
     * @return iterable<string, array{string, bool}>
     */
    public static function interactiveSwitches(): iterable
    {
        yield 'attribute' => ['interactive="true"', false];
        yield 'config' => ['', true];
    }

    /**
     * Borders, with the padding keeping the chosen files clear of the icon.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function iconPaddings(): iterable
    {
        yield 'bottom' => ['bottom', 'fc:pr-6'];
        yield 'full' => ['full', 'fc:pr-10'];
    }
}
