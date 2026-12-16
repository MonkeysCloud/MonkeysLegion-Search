<?php

declare(strict_types=1);

namespace MonkeysLegion\Search\Tests\Unit\Engines;

use MonkeysLegion\Search\Contracts\SearchEngineInterface;
use MonkeysLegion\Search\Engine\NullEngine as LegacyNullEngine;
use MonkeysLegion\Search\Engines\ElasticsearchEngine;
use MonkeysLegion\Search\Engines\MeilisearchEngine;
use MonkeysLegion\Search\Engines\NullEngine;
use MonkeysLegion\Search\Engines\OpenSearchEngine;
use MonkeysLegion\Search\Engines\SolrEngine;
use MonkeysLegion\Search\Engines\TypesenseEngine;
use MonkeysLegion\Search\SearchManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class EngineNamespaceTest extends TestCase
{
    /** @return iterable<string, array{string, class-string<SearchEngineInterface>}> */
    public static function drivers(): iterable
    {
        yield 'elasticsearch' => ['elasticsearch', ElasticsearchEngine::class];
        yield 'meilisearch' => ['meilisearch', MeilisearchEngine::class];
        yield 'null' => ['null', NullEngine::class];
        yield 'opensearch' => ['opensearch', OpenSearchEngine::class];
        yield 'solr' => ['solr', SolrEngine::class];
        yield 'typesense' => ['typesense', TypesenseEngine::class];
    }

    /** @param class-string<SearchEngineInterface> $canonical */
    #[DataProvider('drivers')]
    public function testManagerResolvesCanonicalClassesAndLegacyNamesAreAliases(
        string $driver,
        string $canonical,
    ): void {
        $manager = new SearchManager(config: ['engines' => ['default' => ['driver' => $driver]]]);
        $engine = $manager->engine();
        $legacy = str_replace('\\Engines\\', '\\Engine\\', $canonical);

        self::assertSame($canonical, $engine::class);
        self::assertTrue(class_exists($legacy, false));
        self::assertSame($canonical, (new ReflectionClass($legacy))->getName());
        self::assertInstanceOf($legacy, $engine);
    }

    public function testLegacyTypeHintsAcceptCanonicalInstances(): void
    {
        $acceptLegacyType = static fn (LegacyNullEngine $engine): SearchEngineInterface => $engine;
        $engine = new NullEngine();

        self::assertSame($engine, $acceptLegacyType($engine));
        self::assertSame(NullEngine::class, (new LegacyNullEngine())::class);
    }
}
