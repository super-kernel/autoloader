<?php

declare(strict_types=1);

namespace SuperKernel\Autoloader\Exception;

use RuntimeException;

/**
 * Raised when the loader cannot be added to or removed from the SPL autoload stack.
 */
final class ClassLoaderRegistrationException extends RuntimeException implements ClassLoaderExceptionInterface
{
}
