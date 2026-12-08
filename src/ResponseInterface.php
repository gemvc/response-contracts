<?php

declare(strict_types=1);

namespace Gemvc\Response\Contracts;

/**
 * Core HTTP response contract shared across all GEMVC runtimes
 * (Apache, Nginx PHP-FPM, FrankenPHP classic/worker, and OpenSwoole).
 *
 * Implementations own their emission strategy:
 * - Buffered payloads (`JsonResponse`, `XmlResponse`, `CsvResponse`, `HtmlResponse`, `ToonResponse`, `GraphQlResponse`)
 * - Zero-copy / chunked binary downloads (`FileResponse` via `sendfile()` in OpenSwoole or chunked `show()`)
 * - Server-Sent Events / NDJSON AI streams (`AiStreamResponse` via `write()` in OpenSwoole or flushed `show()`)
 * - HTTP/2 gRPC frames & trailers (`GrpcResponse`)
 */
interface ResponseInterface
{
    /**
     * HTTP status code of this response (e.g. 200, 201, 400, 404, 500).
     */
    public function getStatusCode(): int;

    /**
     * Primary `Content-Type` header value (e.g. `application/json`, `text/toon`, `text/event-stream`).
     */
    public function getContentType(): string;

    /**
     * Response headers as a map of header name to a single value or list of values
     * (supporting repeated headers such as multiple `Set-Cookie` entries).
     *
     * @return array<string, string|list<string>>
     */
    public function getHeaders(): array;

    /**
     * Emit status, headers, and body on classic PHP SAPIs (Apache, Nginx PHP-FPM, FrankenPHP).
     *
     * Implementations must never call `die()` or `exit()`.
     */
    public function show(): void;

    /**
     * Emit status, headers, and body (or stream/sendfile/trailers) to an OpenSwoole HTTP response object.
     *
     * @param object $response Native `\OpenSwoole\HTTP\Response` instance (typed as `object` to stay extension-free)
     */
    public function showSwoole(object $response): void;
}
