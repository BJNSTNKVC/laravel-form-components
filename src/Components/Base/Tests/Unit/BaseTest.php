<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Base\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Base\View\Components\Base;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BaseTest extends TestCase
{
    #[Test]
    public function it_posts_by_default(): void
    {
        $this->assertSame('POST', (new Base)->method);
    }

    #[Test]
    #[DataProvider('methods')]
    public function it_reads_the_method_in_any_case(string $method, string $expected): void
    {
        $this->assertSame($expected, (new Base($method))->method);
    }

    /**
     * Methods as written, with the method the form uses.
     *
     * @return iterable<string, array{string, string}>
     */
    public static function methods(): iterable
    {
        yield 'upper case' => ['PUT', 'PUT'];
        yield 'lower case' => ['put', 'PUT'];
        yield 'mixed case' => ['Patch', 'PATCH'];
    }
}
