<?php

/**
 * Interface representing standard and extended HTTP status codes. These codes
 * are represented as an interface so that developers may implement it and then
 * use parent::[CODE] to gain a code, or to extend the codes using
 * static::[CODE] and override their default description.
 *
 * This allows for codes to be repurposed in a natural way where the core,
 * traditional use would not be meaningful.
 *
 * PHP version 5.3
 *
 * @category StatusCode
 *
 * @package Teapot\StatusCode
 *
 * @author    Barney Hanlon <barney@shrikeh.net>
 * @copyright 2013-2016 B Hanlon. All rights reserved.
 * @license   MIT http://opensource.org/licenses/MIT
 *
 * @see https://github.com/teapot-php/status-code
 * @see http://lists.w3.org/Archives/Public/public-web-perf/2013Apr/att-0007/WebRequestStatusCodes4.html
 */

namespace Teapot\StatusCode;

use Teapot\StatusCode\RFC\RFC6585;
use Teapot\StatusCode\RFC\RFC7168;
use Teapot\StatusCode\RFC\RFC7231;
use Teapot\StatusCode\RFC\RFC7232;
use Teapot\StatusCode\RFC\RFC7233;
use Teapot\StatusCode\RFC\RFC7234;
use Teapot\StatusCode\RFC\RFC7235;
use Teapot\StatusCode\RFC\RFC7538;
use Teapot\StatusCode\RFC\RFC7540;
use Teapot\StatusCode\RFC\RFC7725;
use Teapot\StatusCode\RFC\RFC9110;

/**
 * Interface representing standard and extended HTTP status codes. These codes
 * are represented as an interface so that developers may implement it and then
 * use parent::[CODE] to gain a code, or to extend the codes using
 * static::[CODE] and override their default description.
 *
 * This allows for codes to be repurposed in a natural way where the core,
 * traditional use would not be meaningful.
 *
 * @category StatusCode
 *
 * @package Teapot\StatusCode
 *
 * @author    Barney Hanlon <barney@shrikeh.net>
 * @copyright 2013-2016 B Hanlon. All rights reserved.
 * @license   MIT http://opensource.org/licenses/MIT
 *
 * @see https://github.com/teapot-php/status-code
 * @see http://lists.w3.org/Archives/Public/public-web-perf/2013Apr/att-0007/WebRequestStatusCodes4.html
 */
interface Http extends
    RFC6585,
    RFC7168,
    RFC7231,
    RFC7232,
    RFC7233,
    RFC7234,
    RFC7235,
    RFC7538,
    RFC7540,
    RFC7725,
    RFC9110
{
}
