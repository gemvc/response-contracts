<?php

declare(strict_types=1);

namespace Gemvc\Response\Contracts;

/**
 * Contract for self-documenting GEMVC response types.
 *
 * When a Service method declares a return type implementing this interface
 * (e.g. `JsonResponse`, `ToonResponse`, `CsvResponse`, `XmlResponse`, `FileResponse`,
 * `AiStreamResponse`, `GraphQlResponse`, `GrpcResponse`), the documentation generator
 * inspects the return type via Reflection and delegates example rendering here —
 * requiring zero format-specific `if/else` logic in the core or documentation package.
 */
interface DocumentableResponseInterface
{
    /**
     * Canonical MIME media type produced by this response class
     * (e.g. `application/json`, `text/toon`, `text/csv`, `text/event-stream`, `application/grpc+proto`).
     */
    public static function mediaType(): string;

    /**
     * Build a documentation specification from a raw example payload
     * (originating from `ApiService::mockResponse()`, JSON fixtures, or `Table::payloadFields()`).
     */
    public static function documentExample(mixed $example, int $statusCode = 200): ResponseDocSpec;
}
