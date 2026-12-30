<?php

declare(strict_types=1);

namespace SuperKernel\Autoloader\Tests\Support;

use Composer\Autoload\ClassLoader;

use function class_exists;
use function interface_exists;
use function str_starts_with;
use function trait_exists;

/**
 * Loads PHPUnit's classes before a test takes over the SPL stack.
 *
 * After the takeover the loader under test is the only SPL callback, so PHPUnit could no longer load the classes that
 * report a failure or an assertion count from the child process, and the parent would see the test pass.
 */
final class TestRunnerClasses
{
    public static function load(): void
    {
        foreach (ClassLoader::getRegisteredLoaders() as $loader) {
            foreach ($loader->getClassMap() as $class => $_file) {
                if (str_starts_with($class, 'PHPUnit\\') || str_starts_with($class, 'SebastianBergmann\\')) {
                    class_exists($class) || interface_exists($class) || trait_exists($class);
                }
            }
        }
    }
}
