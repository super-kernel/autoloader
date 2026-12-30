<?php

declare(strict_types=1);

namespace SuperKernel\Autoloader\Exception;

use InvalidArgumentException;
use RuntimeException;

use function array_key_first;
use function count;
use function is_string;
use function sprintf;

/**
 * Raised by AutoLoader::unregister() while a mapped symbol is not loaded yet; the loader stays registered.
 */
final class UnloadedClassMapException extends RuntimeException implements ClassLoaderExceptionInterface
{
    /**
     * @var non-empty-array<class-string, non-empty-string>
     */
    private readonly array $unloadedClassMap;

    /**
     * @var class-string
     */
    private readonly string $firstClassName;

    /**
     * @param non-empty-array<class-string, non-empty-string> $unloadedClassMap Pending mappings in insertion order
     *
     * @throws InvalidArgumentException When the pending mappings are empty
     */
    public function __construct(array $unloadedClassMap)
    {
        $firstClassName = array_key_first($unloadedClassMap);

        if (!is_string($firstClassName)) {
            throw new InvalidArgumentException('An unloaded classmap must not be empty.');
        }

        $this->unloadedClassMap = $unloadedClassMap;
        $this->firstClassName = $firstClassName;

        $others = count($unloadedClassMap) - 1;

        parent::__construct(0 === $others
            ? sprintf(
                'Cannot unregister the class loader: mapped symbol "%s" is not loaded yet; '
                . 'load it first or keep the loader registered.',
                $firstClassName,
            )
            : sprintf(
                'Cannot unregister the class loader: mapped symbol "%s" and %d other%s are not loaded yet; '
                . 'load them first or keep the loader registered.',
                $firstClassName,
                $others,
                1 === $others ? '' : 's',
            ));
    }

    /**
     * @return non-empty-array<class-string, non-empty-string>
     */
    public function classMap(): array
    {
        return $this->unloadedClassMap;
    }

    /**
     * @return class-string
     */
    public function firstClassName(): string
    {
        return $this->firstClassName;
    }
}
