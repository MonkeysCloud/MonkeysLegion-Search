# Changelog

All notable changes to `monkeyslegion-search` will be documented in this file.

## [Unreleased]

### Changed
- Consolidated all search adapters under `MonkeysLegion\Search\Engines`. The six previous `MonkeysLegion\Search\Engine` class names remain available as Composer-loaded aliases.
- Unified the in-memory Null adapter and standardized Meilisearch on the shared HTTP client already used by `SearchManager`. See the README for behavior differences.

### Fixed
- Kept HTTP response status flags immutable without invalid readonly property hooks, so the shared adapter transport can load its response class.

## [1.0.0] — 2026-05-14

### Added
- Core contracts: `SearchEngineInterface`, `IndexManagerInterface`, `QueryBuilderInterface`
- Attribute-driven indexing: `#[Searchable]`, `#[SearchField]`, `#[SearchIndex]`
- DTOs: `SearchQuery`, `SearchResult`, `SearchHit`, `Facet`, `IndexConfig`
- Fluent `Builder` for constructing search queries
- Index syncing from Entity metadata via `IndexSyncer`
- Engine adapters: Meilisearch, Typesense, OpenSearch, Elasticsearch, Solr, Null
- `SearchManager` multi-engine facade with driver resolution
- `SearchProvider` for DI container registration
- Hybrid BM25+vector search support (OpenSearch, Elasticsearch, Typesense)
- Internal cURL-based HTTP client for zero external dependencies
- Backed enums: `EngineDriver`, `SortDirection`, `FieldType`
