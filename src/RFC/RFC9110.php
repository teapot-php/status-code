<?php

/**
 * Interface representing HTTP status codes for RFC9110 that RFC9110 renamed
 * from their names in earlier RFCs. These codes are represented as an
 * interface so that developers may implement it and then use parent::[CODE] to
 * gain a code, or to extend the codes using static::[CODE] and override their
 * default description.
 *
 * This allows for codes to be repurposed in a natural way where the core,
 * traditional use would not be meaningful.
 *
 * @category StatusCode
 *
 * @package Teapot\StatusCode\RFC
 *
 * @author  Andreas Möller <am@localheinz.com>
 * @license MIT http://opensource.org/licenses/MIT
 *
 * @see https://github.com/teapot-php/status-code
 * @see https://datatracker.ietf.org/doc/html/rfc9110
 */

namespace Teapot\StatusCode\RFC;

use Teapot\StatusCode\RFC\Status\InternetStandard;
use Teapot\StatusCode\RFC\Stream\IETF;

/**
 * Interface representing HTTP status codes for RFC9110 that RFC9110 renamed
 * from their names in earlier RFCs. These codes are represented as an
 * interface so that developers may implement it and then use parent::[CODE] to
 * gain a code, or to extend the codes using static::[CODE] and override their
 * default description.
 *
 * This allows for codes to be repurposed in a natural way where the core,
 * traditional use would not be meaningful.
 *
 * @category StatusCode
 *
 * @package Teapot\StatusCode\RFC
 *
 * @author  Andreas Möller <am@localheinz.com>
 * @license MIT http://opensource.org/licenses/MIT
 *
 * @see https://github.com/teapot-php/status-code
 * @see https://datatracker.ietf.org/doc/html/rfc9110
 */
interface RFC9110 extends
    IETF,
    InternetStandard
{
    /**
     * The 413 (Content Too Large) status code indicates that the server is
     * refusing to process a request because the request content is larger
     * than the server is willing or able to process. The server MAY terminate
     * the request, if the protocol version in use allows it; otherwise, the
     * server MAY close the connection.
     *
     * If the condition is temporary, the server SHOULD generate a Retry-After
     * header field to indicate that it is temporary and after what time the
     * client MAY try again.
     *
     * @see https://datatracker.ietf.org/doc/html/rfc9110#section-15.5.14
     *
     * @var int
     */
    public const CONTENT_TOO_LARGE = 413;

    /**
     * The 422 (Unprocessable Content) status code indicates that the server
     * understands the content type of the request content (hence a 415
     * (Unsupported Media Type) status code is inappropriate), and the syntax
     * of the request content is correct, but it was unable to process the
     * contained instructions. For example, this status code can be sent if an
     * XML request content contains well-formed (i.e., syntactically correct),
     * but semantically erroneous XML instructions.
     *
     * @see https://datatracker.ietf.org/doc/html/rfc9110#section-15.5.21
     *
     * @var int
     */
    public const UNPROCESSABLE_CONTENT = 422;
}
