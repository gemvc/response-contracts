<?php
declare(strict_types=1);

namespace Gemvc\Response\Contracts\Tests\Unit;

use Gemvc\Response\Contracts\CodecInterface;
use Gemvc\Response\Contracts\EncryptionInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use SensitiveParameter;

final class ProtocolContractsTest extends TestCase
{
    public function testCodecContract(): void
    {
        $interface = new ReflectionClass(CodecInterface::class);
        self::assertTrue($interface->isInterface());
        self::assertCount(3, $interface->getMethods());
        $this->assertSignature($interface->getMethod('id'), [], 'string');
        $this->assertSignature($interface->getMethod('encode'), ['mixed'], 'string');
        $this->assertSignature($interface->getMethod('decode'), ['string'], 'mixed');
    }

    public function testEncryptionContract(): void
    {
        $interface = new ReflectionClass(EncryptionInterface::class);
        self::assertTrue($interface->isInterface());
        self::assertCount(3, $interface->getMethods());
        $this->assertSignature($interface->getMethod('id'), [], 'string');
        $encrypt = $interface->getMethod('encrypt');
        $decrypt = $interface->getMethod('decrypt');
        $this->assertSignature($encrypt, ['string', 'string', 'string'], 'array');
        $this->assertSignature($decrypt, ['string', 'string', 'string', 'string', 'string'], 'string');
        self::assertCount(1, $encrypt->getParameters()[1]->getAttributes(SensitiveParameter::class));
        self::assertCount(1, $decrypt->getParameters()[3]->getAttributes(SensitiveParameter::class));
    }

    /** @param list<string> $parameters */
    private function assertSignature(ReflectionMethod $method, array $parameters, string $return): void
    {
        self::assertTrue($method->isPublic());
        self::assertFalse($method->isStatic());
        self::assertCount(count($parameters), $method->getParameters());
        foreach ($method->getParameters() as $index => $parameter) {
            $type = $parameter->getType();
            self::assertInstanceOf(ReflectionNamedType::class, $type);
            self::assertSame($parameters[$index], $type->getName());
            self::assertFalse($parameter->isOptional());
        }
        $type = $method->getReturnType();
        self::assertInstanceOf(ReflectionNamedType::class, $type);
        self::assertSame($return, $type->getName());
    }
}
