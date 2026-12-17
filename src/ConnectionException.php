<?php

declare(strict_types=1);

namespace Wonkka;

/** The request never got an answer: no network, a timeout, a bad host. */
class ConnectionException extends \RuntimeException
{
}
