<?php

declare(strict_types=1);

namespace Atoolo\Deployment\Service;

/**
 * Optional extension of DeploymentExecutable for tasks that need
 * parameters of the caller, e.g. the resource roots to warm up.
 *
 * The context originates from the console option `--context key=value`
 * or from the query/body parameters of `/api/admin/deploy` and
 * `/api/admin/warm-up`. Tasks implementing this interface are called with
 * executeWithContext() instead of execute().
 */
interface ContextAwareDeploymentExecutable extends DeploymentExecutable
{
    /**
     * @param array<string, mixed> $context
     */
    public function executeWithContext(array $context): void;
}
