<?php

declare(strict_types=1);

/**
 * @see https://github.com/teapot-php/status-code
 */

namespace Teapot\StatusCode;

final class UnknownStatusCode extends \InvalidArgumentException
{
    public static function fromInt(int $value): self
    {
        return new self(\sprintf(
            'Status code %d does not have a reason phrase in the IANA HTTP Status Code Registry.',
            $value,
        ));
    }
}
