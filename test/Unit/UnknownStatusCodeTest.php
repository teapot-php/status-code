<?php

declare(strict_types=1);

/**
 * @see https://github.com/teapot-php/status-code
 */

namespace Teapot\StatusCode\Test\Unit;

use PHPUnit\Framework;
use Teapot\StatusCode\UnknownStatusCode;

/**
 * @covers \Teapot\StatusCode\UnknownStatusCode
 */
final class UnknownStatusCodeTest extends Framework\TestCase
{
    public function testFromIntReturnsUnknownStatusCode(): void
    {
        $value = \random_int(
            600,
            999,
        );

        $exception = UnknownStatusCode::fromInt($value);

        $expected = \sprintf(
            'Status code %d does not have a reason phrase in the IANA HTTP Status Code Registry.',
            $value,
        );

        self::assertSame($expected, $exception->getMessage());
    }
}
