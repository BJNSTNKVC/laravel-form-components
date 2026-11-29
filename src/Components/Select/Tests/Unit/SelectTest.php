<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Select\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Select\View\Components\Select;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SelectTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Select($name))->name);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('home_country', (new Select('Home country'))->id);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('billing_country', (new Select('country', id: 'billing_country'))->id);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Select($name))->title);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Where you live', (new Select('country', title: 'Where you live'))->title);
    }

    #[Test]
    public function it_has_no_options_by_default(): void
    {
        $this->assertSame([], (new Select('country'))->options);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_reads_options_from_text(string $values, string $expected): void
    {
        $this->assertSame($expected, $this->choices(new Select('country', values: $values)));
    }

    #[Test]
    public function it_numbers_the_options_of_a_list(): void
    {
        $this->assertSame('0: Serbia, 1: Spain', $this->choices(new Select('country', values: ['Serbia', 'Spain'])));
    }

    #[Test]
    public function it_keeps_the_keys_of_an_array_as_option_values(): void
    {
        $this->assertSame('en_GB: English, 10: Ten', $this->choices(new Select('country', values: ['en_GB' => 'English', 10 => 'Ten'])));
    }

    #[Test]
    public function it_reads_options_from_a_collection(): void
    {
        $this->assertSame('rs: Serbia', $this->choices(new Select('country', values: collect(['rs' => 'Serbia']))));
    }

    #[Test]
    public function it_reads_options_from_a_model(): void
    {
        $this->assertSame('1: John, 2: Jane', $this->choices(new Select('user', model: $this->users(), modelValue: 'first_name')));
    }

    #[Test]
    public function it_prefers_the_model_over_values(): void
    {
        $this->assertSame('1: John, 2: Jane', $this->choices(new Select('user', values: 'Serbia, Spain', model: $this->users(), modelValue: 'first_name')));
    }

    #[Test]
    public function it_takes_option_values_from_a_given_model_key(): void
    {
        $this->assertSame(
            'john@example.com: John, jane@example.com: Jane',
            $this->choices(new Select('user', model: $this->users(), modelKey: 'email', modelValue: 'first_name')),
        );
    }

    #[Test]
    public function it_shows_the_model_key_without_a_model_value(): void
    {
        $this->assertSame('1: 1, 2: 2', $this->choices(new Select('user', model: $this->users())));
    }

    #[Test]
    public function it_adds_no_data_to_options_by_default(): void
    {
        $select = new Select('user', model: $this->users(), modelValue: 'first_name');

        $this->assertSame([null, null], array_column($select->options, 'data'));
    }

    #[Test]
    public function it_adds_model_data_to_options(): void
    {
        $select = new Select('user', model: $this->users(), modelValue: 'first_name', jsDataKey: 'last-name', jsDataValue: 'last_name');

        $this->assertSame('last-name', $select->jsDataKey);
        $this->assertSame(['Doe', 'Does'], array_column($select->options, 'data'));
    }

    #[Test]
    public function it_adds_no_data_without_a_data_key(): void
    {
        $select = new Select('user', model: $this->users(), modelValue: 'first_name', jsDataValue: 'last_name');

        $this->assertSame([null, null], array_column($select->options, 'data'));
    }

    #[Test]
    public function it_has_no_placeholder_by_default(): void
    {
        $this->assertNull((new Select('country'))->placeholder);
    }

    #[Test]
    public function it_keeps_a_given_placeholder(): void
    {
        $this->assertSame('Choose a country', (new Select('country', placeholder: 'Choose a country'))->placeholder);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Select('country'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Select('country', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new Select('country'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new Select('country', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new Select('country'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new Select('country', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new Select('country'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new Select('country', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Select('country', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Select('country', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new Select('country', showIcon: $given))->showIcon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.select' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new Select('country'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new Select('country'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new Select('country', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new Select('country', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new Select('country', icon: $this->iconFile()))->icon);
    }

    #[Test]
    public function it_chooses_no_option_by_default(): void
    {
        $this->assertSame('', $this->selected(new Select('country', values: 'Serbia, Spain')));
    }

    #[Test]
    public function it_chooses_the_option_named_by_the_default(): void
    {
        $this->assertSame('spain', $this->selected(new Select('country', values: 'Serbia, Spain', default: 'Spain')));
    }

    #[Test]
    public function it_chooses_the_model_option_named_by_the_default(): void
    {
        $this->assertSame('2', $this->selected(new Select('user', model: $this->users(), modelValue: 'first_name', default: 'Jane')));
    }

    #[Test]
    #[DataProvider('unmatchedDefaults')]
    public function it_chooses_no_option_for_a_default_naming_none(string $default): void
    {
        $this->assertSame('', $this->selected(new Select('country', values: 'rs: Serbia, es: Spain', default: $default)));
    }

    #[Test]
    #[DataProvider('oldInputs')]
    public function it_prefers_old_input_over_the_default(mixed $old, string $expected): void
    {
        $this->withOldInput(['country' => $old]);

        $this->assertSame($expected, $this->selected(new Select('country', values: 'rs: Serbia, es: Spain, pt: Portugal', default: 'Serbia')));
    }

    #[Test]
    public function it_keeps_the_default_without_old_input(): void
    {
        $this->withOldInput(['country' => null]);

        $this->assertSame('rs', $this->selected(new Select('country', values: 'rs: Serbia, es: Spain', default: 'Serbia')));
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['home_country', 'home_country'];
        yield 'kebab case' => ['home-country', 'home_country'];
        yield 'words' => ['Home country', 'home_country'];
    }

    /**
     * Names as written, with the title taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function titles(): iterable
    {
        yield 'one word' => ['country', 'Country'];
        yield 'snake case' => ['home_country', 'Home Country'];
        yield 'kebab case' => ['home-country', 'Home Country'];
    }

    /**
     * Options written as text, with the options they make.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function texts(): iterable
    {
        yield 'labels' => ['Serbia, North Macedonia', 'serbia: Serbia, north-macedonia: North Macedonia'];
        yield 'values and labels' => ['rs: Serbia, mk:North Macedonia', 'rs: Serbia, mk: North Macedonia'];
        yield 'colon in a label' => ['early: 9:30, late: 17:30', 'early: 9:30, late: 17:30'];
        yield 'loose commas' => [' Serbia ,Spain,, ', 'serbia: Serbia, spain: Spain'];
    }

    /**
     * Defaults naming no option, only something like one.
     *
     * @return iterable<string, array{string}>
     */
    public static function unmatchedDefaults(): iterable
    {
        yield 'value' => ['es'];
        yield 'wildcard' => ['S*'];
        yield 'other case' => ['spain'];
    }

    /**
     * Old input, with the option values it chooses.
     *
     * @return iterable<string, array{mixed, string}>
     */
    public static function oldInputs(): iterable
    {
        yield 'value' => ['es', 'es'];
        yield 'values' => [['es', 'pt'], 'es, pt'];
        yield 'emptied' => ['', ''];
        yield 'unknown' => ['fr', ''];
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
        yield 'png' => ['/icons/country.png', '<img src="/icons/country.png" alt="">'];
        yield 'svg' => ['/icons/country.svg', '<img src="/icons/country.svg" alt="">'];
        yield 'escaped' => ['/icons/country.png?size=24&theme="dark"', '<img src="/icons/country.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }

    /**
     * Options written as value and label pairs.
     */
    private function choices(Select $select): string
    {
        return implode(', ', array_map(fn (array $option): string => $option['value'].': '.$option['label'], $select->options));
    }

    /**
     * Values of the chosen options, comma separated.
     */
    private function selected(Select $select): string
    {
        return implode(', ', array_column(array_filter($select->options, fn (array $option): bool => $option['selected']), 'value'));
    }

    /**
     * Users standing in for model records.
     *
     * @return list<object{id: int, first_name: string, last_name: string, email: string}>
     */
    private function users(): array
    {
        return [
            (object) ['id' => 1, 'first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com'],
            (object) ['id' => 2, 'first_name' => 'Jane', 'last_name' => 'Does', 'email' => 'jane@example.com'],
        ];
    }
}
