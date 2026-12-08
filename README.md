# gemvc/response-contracts

Zero-dependency HTTP response and auto-documentation contracts for the [GEMVC](https://gemvc.de) framework ecosystem.

## Purpose

Just as `gemvc/connection-contracts` decouples database adapters from the GEMVC core, `gemvc/response-contracts` decouples response formats and auto-documentation from `gemvc/library`:

- **`ResponseInterface`** — Runtime emission contract across Apache, Nginx PHP-FPM, FrankenPHP, and OpenSwoole (`getStatusCode`, `getContentType`, `getHeaders`, `show`, `showSwoole`).
- **`DocumentableResponseInterface`** — Self-documenting response contract (`mediaType`, `documentExample`) enabling automatic multi-format documentation (JSON, XML, CSV, HTML, TOON, File downloads, AI SSE/NDJSON streams, GraphQL, gRPC) without format-specific `if/else` logic in core or documentation generators.
- **`ResponseDocSpec`** — Immutable `readonly` specification describing `mediaType`, `syntaxHint`, `exampleBody`, `statusCode`, `headers`, `isStreaming`, and `isBinary`.

## Installation

```bash
composer require gemvc/response-contracts
```

## Requirements

- PHP `>= 8.2`
- Zero runtime dependencies

## Quality

```bash
composer phpstan   # PHPStan Level 9
composer test      # PHPUnit
```

## License

MIT
