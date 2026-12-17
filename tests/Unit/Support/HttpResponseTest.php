<?php

declare(strict_types=1);

namespace MonkeysLegion\Search\Tests\Unit\Support;

use MonkeysLegion\Search\Support\HttpResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(HttpResponse::class)]
final class HttpResponseTest extends TestCase
{
    /** @return iterable<string, array{int, bool, bool, bool}> */
    public static function statuses(): iterable
    {
        yield 'successful' => [200, true, false, false];
        yield 'redirect' => [300, false, false, false];
        yield 'client error' => [400, false, true, false];
        yield 'server error' => [500, false, false, true];
    }

    #[DataProvider('statuses')]
    public function testStatusFlags(int $status, bool $success, bool $clientError, bool $serverError): void
    {
        $response = new HttpResponse($status, '');

        self::assertSame($success, $response->isSuccess);
        self::assertSame($clientError, $response->isClientError);
        self::assertSame($serverError, $response->isServerError);
    }
}
