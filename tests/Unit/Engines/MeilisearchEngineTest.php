<?php

declare(strict_types=1);

namespace MonkeysLegion\Search\Tests\Unit\Engines;

use MonkeysLegion\Search\Engines\MeilisearchEngine;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class MeilisearchEngineTest extends TestCase
{
    #[TestWith(['in'])]
    #[TestWith(['IN'])]
    public function testCompilesInFilter(string $operator): void
    {
        $engine = new MeilisearchEngine();
        $compile = new ReflectionMethod($engine, 'buildFilter');

        self::assertSame('category IN ["books", "games"]', $compile->invoke($engine, [
            ['field' => 'category', 'operator' => $operator, 'value' => ['books', 'games']],
        ]));
    }
}
