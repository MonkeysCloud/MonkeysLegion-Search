<?php

declare(strict_types=1);

namespace MonkeysLegion\Search;

// Register eagerly: PHP does not autoload an alias when checking an instanceof or a parameter type.
class_alias(Engines\ElasticsearchEngine::class, Engine\ElasticsearchEngine::class);
class_alias(Engines\MeilisearchEngine::class, Engine\MeilisearchEngine::class);
class_alias(Engines\NullEngine::class, Engine\NullEngine::class);
class_alias(Engines\OpenSearchEngine::class, Engine\OpenSearchEngine::class);
class_alias(Engines\SolrEngine::class, Engine\SolrEngine::class);
class_alias(Engines\TypesenseEngine::class, Engine\TypesenseEngine::class);
