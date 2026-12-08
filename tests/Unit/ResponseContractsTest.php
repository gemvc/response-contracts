<?php

declare(strict_types=1);

namespace Gemvc\Response\Contracts\Tests\Unit;

use Gemvc\Response\Contracts\DocumentableResponseInterface;
use Gemvc\Response\Contracts\ResponseDocSpec;
use Gemvc\Response\Contracts\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class ResponseContractsTest extends TestCase
{
    public function testResponseDocSpecDefaultsAndFlags(): void
    {
        $spec = new ResponseDocSpec(
            mediaType: 'application/json',
            syntaxHint: ResponseDocSpec::SYNTAX_JSON,
            exampleBody: '{"response_code":200,"message":"OK","data":{}}',
        );

        $this->assertSame('application/json', $spec->mediaType);
        $this->assertSame('json', $spec->syntaxHint);
        $this->assertSame(200, $spec->statusCode);
        $this->assertSame([], $spec->headers);
        $this->assertFalse($spec->isStreaming);
        $this->assertFalse($spec->isBinary);
    }

    public function testResponseDocSpecSupportsToonStreamingBinaryAndGrpc(): void
    {
        $toon = new ResponseDocSpec(
            mediaType: 'text/toon',
            syntaxHint: ResponseDocSpec::SYNTAX_TOON,
            exampleBody: "users[2]{id,name}:\n  1,Alice\n  2,Bob",
            statusCode: 200,
        );
        $this->assertSame('toon', $toon->syntaxHint);
        $this->assertFalse($toon->isStreaming);
        $this->assertFalse($toon->isBinary);

        $sse = new ResponseDocSpec(
            mediaType: 'text/event-stream',
            syntaxHint: ResponseDocSpec::SYNTAX_SSE,
            exampleBody: "event: token\ndata: {\"delta\":\"Hello\"}\n\n",
            statusCode: 200,
            headers: ['Cache-Control' => 'no-cache'],
            isStreaming: true,
        );
        $this->assertTrue($sse->isStreaming);
        $this->assertFalse($sse->isBinary);

        $file = new ResponseDocSpec(
            mediaType: 'application/pdf',
            syntaxHint: ResponseDocSpec::SYNTAX_BINARY,
            exampleBody: 'Binary PDF download (report.pdf)',
            statusCode: 200,
            headers: ['Content-Disposition' => 'attachment; filename="report.pdf"'],
            isBinary: true,
        );
        $this->assertTrue($file->isBinary);
        $this->assertFalse($file->isStreaming);

        $grpc = new ResponseDocSpec(
            mediaType: 'application/grpc+proto',
            syntaxHint: ResponseDocSpec::SYNTAX_PROTOBUF,
            exampleBody: 'message UserReply { int64 id = 1; string name = 2; }',
            statusCode: 200,
            headers: ['grpc-status' => '0'],
            isStreaming: false,
            isBinary: true,
        );
        $this->assertSame('protobuf', $grpc->syntaxHint);
        $this->assertSame('0', $grpc->headers['grpc-status']);
    }

    public function testResponseAndDocumentableInterfacesWorkTogether(): void
    {
        $response = new class implements ResponseInterface, DocumentableResponseInterface {
            public function getStatusCode(): int
            {
                return 201;
            }

            public function getContentType(): string
            {
                return self::mediaType();
            }

            public function getHeaders(): array
            {
                return [
                    'Content-Type' => self::mediaType(),
                    'Set-Cookie' => ['a=1', 'b=2'],
                ];
            }

            public function show(): void
            {
            }

            public function showSwoole(object $response): void
            {
            }

            public static function mediaType(): string
            {
                return 'text/toon';
            }

            public static function documentExample(mixed $example, int $statusCode = 200): ResponseDocSpec
            {
                return new ResponseDocSpec(
                    mediaType: self::mediaType(),
                    syntaxHint: ResponseDocSpec::SYNTAX_TOON,
                    exampleBody: is_string($example) ? $example : 'id: 1',
                    statusCode: $statusCode,
                );
            }
        };

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('text/toon', $response->getContentType());
        $this->assertSame(['a=1', 'b=2'], $response->getHeaders()['Set-Cookie']);

        $spec = $response::documentExample("id: 1\nname: Alice", 201);
        $this->assertSame('text/toon', $spec->mediaType);
        $this->assertSame(ResponseDocSpec::SYNTAX_TOON, $spec->syntaxHint);
        $this->assertSame(201, $spec->statusCode);
        $this->assertStringContainsString('name: Alice', $spec->exampleBody);
    }
}
