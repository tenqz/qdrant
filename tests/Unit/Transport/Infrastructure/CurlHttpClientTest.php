<?php

declare(strict_types=1);

namespace Tenqz\Qdrant\Tests\Unit\Transport\Infrastructure;

use PHPUnit\Framework\TestCase;
use Tenqz\Qdrant\Transport\Domain\Exception\NetworkException;
use Tenqz\Qdrant\Transport\Infrastructure\CurlHttpClient;

final class CurlHttpClientTest extends TestCase
{
    /** @testdox Invalid URLs raise a network exception without cURL deprecations */
    public function testMalformedUrlWithoutDeprecations(): void
    {
        // A malformed host fails locally before any network connection.
        $client = new CurlHttpClient('http://[');
        $this->expectException(NetworkException::class);

        set_error_handler(static function (int $severity, string $message): void {
            throw new \ErrorException($message, 0, $severity);
        }, E_DEPRECATED);

        try {
            $client->request('GET', '/');
        } finally {
            restore_error_handler();
        }
    }
}
