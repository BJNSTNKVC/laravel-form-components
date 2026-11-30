<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Button\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\FormComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    #[Test]
    public function it_keeps_the_name(): void
    {
        $this->assertSame('save', (new Button('save'))->name);
    }

    #[Test]
    public function it_has_no_name_by_default(): void
    {
        $this->assertNull((new Button)->name);
    }

    #[Test]
    #[DataProvider('ids')]
    public function it_takes_its_id_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Button($name))->id);
    }

    #[Test]
    public function it_keeps_a_given_id(): void
    {
        $this->assertSame('publish', (new Button('save', id: 'publish'))->id);
    }

    #[Test]
    #[DataProvider('emptyNames')]
    public function it_has_no_id_without_a_name(?string $name): void
    {
        $this->assertNull((new Button($name))->id);
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_takes_its_title_from_the_name(string $name, string $expected): void
    {
        $this->assertSame($expected, (new Button($name))->title);
    }

    #[Test]
    public function it_keeps_a_given_title(): void
    {
        $this->assertSame('Save changes', (new Button('save', title: 'Save changes'))->title);
    }

    #[Test]
    public function it_has_an_empty_title_without_a_name(): void
    {
        $this->assertSame('', (new Button)->title);
    }

    #[Test]
    public function it_has_no_link_by_default(): void
    {
        $this->assertNull((new Button('save'))->link);
    }

    #[Test]
    public function it_keeps_a_given_link(): void
    {
        $this->assertSame('/login', (new Button('login', link: '/login'))->link);
    }

    #[Test]
    public function it_takes_its_border_radius_from_the_config(): void
    {
        config()->set('form_components.button_radius', 'rounded-m');

        $this->assertSame('rounded-m', (new Button('save'))->borderRadius);
    }

    #[Test]
    public function it_keeps_a_given_border_radius(): void
    {
        $this->assertSame('squared', (new Button('save', borderRadius: 'squared'))->borderRadius);
    }

    #[Test]
    public function it_renders_the_button_view(): void
    {
        $this->assertSame('form-components::button', (new Button('save'))->render()->name());
    }

    /**
     * Names as written, with the id taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function ids(): iterable
    {
        yield 'one word' => ['save', 'save'];
        yield 'snake case' => ['save_changes', 'saveChanges'];
        yield 'kebab case' => ['save-changes', 'saveChanges'];
        yield 'words' => ['Save changes', 'saveChanges'];
    }

    /**
     * Names that leave the button without an id.
     *
     * @return iterable<string, array{?string}>
     */
    public static function emptyNames(): iterable
    {
        yield 'missing' => [null];
        yield 'empty' => [''];
    }

    /**
     * Names as written, with the title taken from them.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function titles(): iterable
    {
        yield 'one word' => ['save', 'Save'];
        yield 'snake case' => ['save_changes', 'Save Changes'];
        yield 'kebab case' => ['save-changes', 'Save Changes'];
    }
}
