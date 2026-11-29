<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Components\Error\Tests\Unit;

use Bjnstnkvc\FormComponents\Components\Error\View\Components\Error;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ErrorTest extends TestCase
{
    #[Test]
    public function it_keeps_the_name_of_its_field(): void
    {
        $this->assertSame('email', (new Error('email'))->name);
    }
}
