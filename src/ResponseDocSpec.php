<?php

declare(strict_types=1);

namespace Gemvc\Response\Contracts;

/**
 * Immutable specification describing how a response type is rendered in
 * GEMVC Auto-Documentation, Postman exports, OpenAPI schemas, and LLM docs.
 */
final readonly class ResponseDocSpec
{
    public const SYNTAX_JSON = 'json';
    public const SYNTAX_XML = 'xml';
    public const SYNTAX_CSV = 'csv';
    public const SYNTAX_HTML = 'html';
    public const SYNTAX_TOON = 'toon';
    public const SYNTAX_SSE = 'sse';
    public const SYNTAX_NDJSON = 'ndjson';
    public const SYNTAX_GRAPHQL = 'graphql';
    public const SYNTAX_PROTOBUF = 'protobuf';
    public const SYNTAX_BINARY = 'binary';
    public const SYNTAX_TEXT = 'text';

    /**
     * @param string $mediaType   MIME media type (e.g. `application/json`, `text/toon`, `text/event-stream`, `application/grpc+proto`)
     * @param string $syntaxHint  Renderer / syntax-highlight hint (use `SYNTAX_*` constants)
     * @param string $exampleBody Formatted text preview for documentation UI and exports
     * @param int    $statusCode  Default documented HTTP status code
     * @param array<string, string> $headers Documented response headers (e.g. `Content-Disposition`, `Cache-Control`, `grpc-status`)
     * @param bool   $isStreaming True for SSE, NDJSON, AI token streams, or streaming gRPC responses
     * @param bool   $isBinary    True for downloadable files (`FileResponse`) or binary Protobuf payloads
     */
    public function __construct(
        public string $mediaType,
        public string $syntaxHint,
        public string $exampleBody,
        public int $statusCode = 200,
        public array $headers = [],
        public bool $isStreaming = false,
        public bool $isBinary = false,
    ) {
    }
}
