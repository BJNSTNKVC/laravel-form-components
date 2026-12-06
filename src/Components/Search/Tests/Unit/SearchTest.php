<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Search\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Search\View\Components\Search;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SearchTest extends TestCase
{
    #[Test]
    #[DataProvider('names')]
    public function it_turns_the_name_into_a_slug(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Search($name))['name']);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_name_from_wire_model(string $attribute): void
    {
        $this->assertSame('profile.firstName', $this->rendered(new Search, [$attribute => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_prefers_a_given_name_over_wire_model(): void
    {
        $this->assertSame('first_name', $this->rendered(new Search('first_name'), ['wire:model' => 'profile.firstName'])['name']);
    }

    #[Test]
    public function it_needs_a_name_or_wire_model(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rendered(new Search);
    }

    #[Test]
    public function it_takes_its_id_from_the_name(): void
    {
        $this->assertSame('search_query', $this->rendered(new Search('Search query'))['id']);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('site_search', $this->rendered(new Search('query', id: 'site_search'))['id']);
    }

    #[Test]
    public function it_takes_its_id_from_wire_model(): void
    {
        $this->assertSame('profile_firstName', $this->rendered(new Search, ['wire:model' => 'profile.firstName'])['id']);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Search($name))['title']);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Search the site', $this->rendered(new Search('query', title: 'Search the site'))['title']);
    }

    #[Test]
    #[DataProvider('modelTitles')]
    public function it_takes_its_title_from_wire_model(string $model, string $expected): void
    {
        $this->assertSame($expected, $this->rendered(new Search, ['wire:model' => $model])['title']);
    }

    #[Test]
    public function it_has_no_value_by_default(): void
    {
        $this->assertNull($this->rendered(new Search('query'))['value']);
    }

    #[Test]
    public function it_keeps_a_given_value(): void
    {
        $this->assertSame('laravel', $this->rendered(new Search('query', value: 'laravel'))['value']);
    }

    #[Test]
    #[DataProvider('oldInputs')]
    public function it_prefers_old_input_over_the_given_value(string $old): void
    {
        $this->withOldInput(['query' => $old]);

        $this->assertSame($old, $this->rendered(new Search('query', value: 'laravel'))['value']);
    }

    #[Test]
    #[DataProvider('missingOldInputs')]
    public function it_keeps_the_given_value_without_old_input_to_show(mixed $old): void
    {
        $this->withOldInput(['query' => $old]);

        $this->assertSame('laravel', $this->rendered(new Search('query', value: 'laravel'))['value']);
    }

    #[Test]
    public function it_has_no_label_classes_by_default(): void
    {
        $this->assertNull((new Search('query'))->label);
    }

    #[Test]
    public function it_keeps_given_label_classes(): void
    {
        $this->assertSame('mb-6', (new Search('query', label: 'mb-6'))->label);
    }

    #[Test]
    public function it_takes_the_label_type_from_the_config(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('floating', (new Search('query'))->labelType);
    }

    #[Test]
    public function it_prefers_a_given_label_type(): void
    {
        config(['form_components.label_type' => 'floating']);

        $this->assertSame('row', (new Search('query', labelType: 'row'))->labelType);
    }

    #[Test]
    public function it_takes_the_border_from_the_config(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('full', (new Search('query'))->border);
    }

    #[Test]
    public function it_prefers_a_given_border(): void
    {
        config(['form_components.border' => 'full']);

        $this->assertSame('bottom', (new Search('query', border: 'bottom'))->border);
    }

    #[Test]
    public function it_takes_the_border_radius_from_the_config(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('rounded', (new Search('query'))->borderRadius);
    }

    #[Test]
    public function it_prefers_a_given_border_radius(): void
    {
        config(['form_components.radius' => 'rounded']);

        $this->assertSame('squared', (new Search('query', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_invalidated_title_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.invalidated_title' => $config]);

        $this->assertSame($expected, (new Search('query', invalidatedTitle: $given))->invalidatedTitle);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_interactive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.interactive' => $config]);

        $this->assertSame($expected, (new Search('query', interactive: $given))->interactive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_icon_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.icon' => $config]);

        $this->assertSame($expected, (new Search('query', showIcon: $given))->showIcon);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_search_clearing_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['form_components.search_clearing' => $config]);

        $this->assertSame($expected, (new Search('query', searchClearing: $given))->searchClearing);
    }

    #[Test]
    public function it_shows_the_cross_icon_by_default(): void
    {
        $icon = (new Search('query'))->searchClearIcon;

        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.search.clear'), $icon);
    }

    #[Test]
    public function it_takes_the_clear_icon_from_the_config(): void
    {
        config(['form_components.icons.search.clear' => '<svg>clear</svg>']);

        $this->assertSame('<svg>clear</svg>', (new Search('query'))->searchClearIcon);
    }

    #[Test]
    public function it_shows_an_image_clear_icon_as_an_image(): void
    {
        config(['form_components.icons.search.clear' => '/icons/clear.png']);

        $this->assertSame('<img src="/icons/clear.png" alt="">', (new Search('query'))->searchClearIcon);
    }

    #[Test]
    public function it_inlines_an_svg_clear_icon_file_when_svg_is_not_an_image_format(): void
    {
        config([
            'form_components.image_formats' => ['.png'],
            'form_components.icons.search.clear' => $this->iconFile(),
        ]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new Search('query'))->searchClearIcon);
    }

    #[Test]
    public function it_shows_the_magnifier_icon_by_default(): void
    {
        $icon = (new Search('query'))->icon;

        $this->assertIsString($icon);
        $this->assertStringStartsWith('<svg', $icon);
        $this->assertSame(config('form_components.icons.search.icon'), $icon);
    }

    #[Test]
    public function it_takes_the_icon_from_the_config(): void
    {
        config(['form_components.icons.search.icon' => '<svg></svg>']);

        $this->assertSame('<svg></svg>', (new Search('query'))->icon);
    }

    #[Test]
    public function it_has_no_icon_when_the_config_leaves_it_out(): void
    {
        config(['form_components.icons' => []]);

        $this->assertSame('', (new Search('query'))->icon);
    }

    #[Test]
    public function it_keeps_icon_markup(): void
    {
        $this->assertSame('<svg></svg>', (new Search('query', icon: '<svg></svg>'))->icon);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_shows_an_image_icon_as_an_image(string $icon, string $expected): void
    {
        $this->assertSame($expected, (new Search('query', icon: $icon))->icon);
    }

    #[Test]
    public function it_inlines_an_svg_file_when_svg_is_not_an_image_format(): void
    {
        config(['form_components.image_formats' => ['.png']]);

        $this->assertSame((string) file_get_contents($this->iconFile()), (new Search('query', icon: $this->iconFile()))->icon);
    }

    /**
     * Names as written, with the name the field submits under.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function names(): iterable
    {
        yield 'snake case' => ['search_query', 'search_query'];
        yield 'kebab case' => ['search-query', 'search_query'];
        yield 'words' => ['Search query', 'search_query'];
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
        yield 'one word' => ['search', 'Search'];
        yield 'snake case' => ['search_query', 'Search Query'];
        yield 'kebab case' => ['search-query', 'Search Query'];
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
        yield 'query' => ['livewire'];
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
        yield 'list' => [['livewire']];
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
        yield 'png' => ['/icons/search.png', '<img src="/icons/search.png" alt="">'];
        yield 'svg' => ['/icons/search.svg', '<img src="/icons/search.svg" alt="">'];
        yield 'escaped' => ['/icons/search.png?size=24&theme="dark"', '<img src="/icons/search.png?size=24&amp;theme=&quot;dark&quot;" alt="">'];
    }
}
