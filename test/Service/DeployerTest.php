<?php

declare(strict_types=1);

namespace Atoolo\Deployment\Test\Service;

use Atoolo\Deployment\Service\ContextAwareDeploymentExecutable;
use Atoolo\Deployment\Service\Deployer;
use Atoolo\Deployment\Service\DeploymentExecutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Deployer::class)]
class DeployerTest extends TestCase
{
    public function testExecute(): void
    {
        $task = $this->createMock(DeploymentExecutable::class);
        $logger = $this->createStub(\Psr\Log\LoggerInterface::class);
        $deployer = new Deployer([$task], $logger);

        $task->expects($this->once())
            ->method('execute');

        $this->assertTrue($deployer->execute());
    }

    public function testExecuteFailed(): void
    {
        $task = $this->createStub(DeploymentExecutable::class);
        $logger = $this->createMock(\Psr\Log\LoggerInterface::class);
        $deployer = new Deployer([$task], $logger);

        $task->method('execute')
            ->willThrowException(new \Exception('Task failed'));

        $logger->expects($this->once())
            ->method('warning');

        $this->assertFalse($deployer->execute());
    }

    public function testContextAwareTaskReceivesContext(): void
    {
        $task = $this->createMock(ContextAwareDeploymentExecutable::class);
        $deployer = new Deployer(
            [$task],
            $this->createStub(\Psr\Log\LoggerInterface::class),
        );

        $task->expects($this->never())->method('execute');
        $task->expects($this->once())
            ->method('executeWithContext')
            ->with(['roots' => ['/a']]);

        $this->assertTrue($deployer->execute(['roots' => ['/a']]));
    }

    public function testPlainTaskIgnoresContext(): void
    {
        $task = $this->createMock(DeploymentExecutable::class);
        $deployer = new Deployer(
            [$task],
            $this->createStub(\Psr\Log\LoggerInterface::class),
        );

        $task->expects($this->once())->method('execute');

        $this->assertTrue($deployer->execute(['roots' => ['/a']]));
    }
}
