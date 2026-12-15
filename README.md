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

## Structured value codecs (development)

`CodecInterface` is an additive, transport-independent contract for reversible structured serialization. Implementations live in their respective format packages and must preserve the interoperable value model, reject duplicate members and malformed inputs, and enforce byte/depth limits. Existing HTTP response interfaces are unchanged. Output-only response formats do not automatically qualify as bidirectional codecs. This contract is not yet a published release.

## Authenticated encryption (development)

`EncryptionInterface` defines authenticated encryption of opaque bytes, independent of codecs and transports. Its detached binary result contains ciphertext, nonce and tag. An integrating adapter can delegate to gemvc/helper 1.2.0 without introducing a runtime dependency in this contracts package. The host chooses the algorithm profile, supplies scoped keys and canonical AAD, and enforces replay protection. Authentication failures must throw; no plaintext or fallback profile is permitted. Format packages need not implement encryption or depend on Helper merely to serialize data.
