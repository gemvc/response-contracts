<?php

declare(strict_types=1);

namespace Gemvc\Response\Contracts;

/**
 * Versioned, transport-independent structured value codec.
 *
 * The interoperable value model is null, bool, UTF-8 string, safe integer,
 * finite float, list, or stdClass map, recursively. Maps and lists must
 * remain distinct, including empty values. Unsupported values must fail
 * rather than be silently coerced.
 *
 * Implementations must enforce configured byte/depth limits and reject
 * ambiguous or malformed input, including duplicate map members.
 * No HTTP emission, network I/O, encryption or application authorization.
 */
interface CodecInterface
{
    /** Stable, versioned identifier for explicit codec selection. */
    public function id(): string;

    /** Encode a supported structured value; reject unsupported values. */
    public function encode(mixed $value): string;

    /** Decode a bounded payload into the interoperable value model. */
    public function decode(string $payload): mixed;
}
