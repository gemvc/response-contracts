<?php
declare(strict_types=1);

namespace Gemvc\Response\Contracts;

/**
 * Authenticated encryption over opaque bytes. No codec, framing or key storage.
 * The host supplies scoped raw keys, canonical AAD and replay protection.
 * Implementations reject invalid input and failed authentication by exception.
 */
interface EncryptionInterface
{
    /** Stable algorithm/profile identifier; selected by trusted host policy. */
    public function id(): string;

    /**
     * Return detached raw binary components; never encode or frame them here.
     *
     * @return array{ciphertext: string, nonce: string, tag: string}
     */
    public function encrypt(string $plaintext, #[\SensitiveParameter] string $key, string $aad): array;

    /** Authenticate before returning plaintext; never fall back to another profile. */
    public function decrypt(
        string $ciphertext,
        string $nonce,
        string $tag,
        #[\SensitiveParameter] string $key,
        string $aad,
    ): string;
}
