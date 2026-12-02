<?php

declare(strict_types=1);

/**
 * @see https://github.com/teapot-php/status-code
 */

namespace Teapot\StatusCode\Test\Unit;

use PHPUnit\Framework;
use Teapot\StatusCode\ReasonPhrase;
use Teapot\StatusCode\UnknownStatusCode;

/**
 * @covers \Teapot\StatusCode\ReasonPhrase
 *
 * @uses \Teapot\StatusCode\UnknownStatusCode
 */
final class ReasonPhraseTest extends Framework\TestCase
{
    /**
     * @dataProvider provideUnknownStatusCode
     */
    public function testForStatusCodeThrowsUnknownStatusCodeWhenStatusCodeIsUnknown(int $statusCode): void
    {
        $this->expectException(UnknownStatusCode::class);

        ReasonPhrase::forStatusCode($statusCode);
    }

    /**
     * @return \Generator<array{0: int}>
     */
    public static function provideUnknownStatusCode(): iterable
    {
        yield [
            -1,
        ];

        yield [
            0,
        ];

        yield [
            99,
        ];

        yield [
            104,
        ];

        yield [
            105,
        ];

        yield [
            199,
        ];

        yield [
            306,
        ];

        yield [
            418,
        ];

        yield [
            420,
        ];

        yield [
            499,
        ];

        yield [
            600,
        ];
    }

    /**
     * @dataProvider provideKnownStatusCodeAndReasonPhrase
     */
    public function testForStatusCodeReturnsReasonPhraseWhenStatusCodeIsKnown(
        int $statusCode,
        string $reasonPhrase
    ): void {
        self::assertSame($reasonPhrase, ReasonPhrase::forStatusCode($statusCode));
    }

    /**
     * @return \Generator<array{0: int, 1: string}>
     */
    public static function provideKnownStatusCodeAndReasonPhrase(): iterable
    {
        yield [
            100,
            'Continue',
        ];

        yield [
            101,
            'Switching Protocols',
        ];

        yield [
            102,
            'Processing',
        ];

        yield [
            103,
            'Early Hints',
        ];

        yield [
            200,
            'OK',
        ];

        yield [
            201,
            'Created',
        ];

        yield [
            202,
            'Accepted',
        ];

        yield [
            203,
            'Non-Authoritative Information',
        ];

        yield [
            204,
            'No Content',
        ];

        yield [
            205,
            'Reset Content',
        ];

        yield [
            206,
            'Partial Content',
        ];

        yield [
            207,
            'Multi-Status',
        ];

        yield [
            208,
            'Already Reported',
        ];

        yield [
            226,
            'IM Used',
        ];

        yield [
            300,
            'Multiple Choices',
        ];

        yield [
            301,
            'Moved Permanently',
        ];

        yield [
            302,
            'Found',
        ];

        yield [
            303,
            'See Other',
        ];

        yield [
            304,
            'Not Modified',
        ];

        yield [
            305,
            'Use Proxy',
        ];

        yield [
            307,
            'Temporary Redirect',
        ];

        yield [
            308,
            'Permanent Redirect',
        ];

        yield [
            400,
            'Bad Request',
        ];

        yield [
            401,
            'Unauthorized',
        ];

        yield [
            402,
            'Payment Required',
        ];

        yield [
            403,
            'Forbidden',
        ];

        yield [
            404,
            'Not Found',
        ];

        yield [
            405,
            'Method Not Allowed',
        ];

        yield [
            406,
            'Not Acceptable',
        ];

        yield [
            407,
            'Proxy Authentication Required',
        ];

        yield [
            408,
            'Request Timeout',
        ];

        yield [
            409,
            'Conflict',
        ];

        yield [
            410,
            'Gone',
        ];

        yield [
            411,
            'Length Required',
        ];

        yield [
            412,
            'Precondition Failed',
        ];

        yield [
            413,
            'Content Too Large',
        ];

        yield [
            414,
            'URI Too Long',
        ];

        yield [
            415,
            'Unsupported Media Type',
        ];

        yield [
            416,
            'Range Not Satisfiable',
        ];

        yield [
            417,
            'Expectation Failed',
        ];

        yield [
            421,
            'Misdirected Request',
        ];

        yield [
            422,
            'Unprocessable Content',
        ];

        yield [
            423,
            'Locked',
        ];

        yield [
            424,
            'Failed Dependency',
        ];

        yield [
            425,
            'Too Early',
        ];

        yield [
            426,
            'Upgrade Required',
        ];

        yield [
            428,
            'Precondition Required',
        ];

        yield [
            429,
            'Too Many Requests',
        ];

        yield [
            431,
            'Request Header Fields Too Large',
        ];

        yield [
            451,
            'Unavailable For Legal Reasons',
        ];

        yield [
            500,
            'Internal Server Error',
        ];

        yield [
            501,
            'Not Implemented',
        ];

        yield [
            502,
            'Bad Gateway',
        ];

        yield [
            503,
            'Service Unavailable',
        ];

        yield [
            504,
            'Gateway Timeout',
        ];

        yield [
            505,
            'HTTP Version Not Supported',
        ];

        yield [
            506,
            'Variant Also Negotiates',
        ];

        yield [
            507,
            'Insufficient Storage',
        ];

        yield [
            508,
            'Loop Detected',
        ];

        yield [
            510,
            'Not Extended',
        ];

        yield [
            511,
            'Network Authentication Required',
        ];
    }
}
