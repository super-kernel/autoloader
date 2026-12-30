<?php

declare(strict_types=1);

namespace SuperKernel\Autoloader\Exception;

use InvalidArgumentException;

/**
 * Raised by the AutoLoader constructor for an empty class name or path, or one that contains a null byte.
 */
final class InvalidClassMapException extends InvalidArgumentException implements ClassLoaderExceptionInterface
{
}
