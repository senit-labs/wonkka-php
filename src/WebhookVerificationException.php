<?php

declare(strict_types=1);

namespace Wonkka;

/** A webhook that does not come from Wonkka, was altered, or is too old. */
class WebhookVerificationException extends \RuntimeException
{
}
