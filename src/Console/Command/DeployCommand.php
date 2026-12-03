<?php

declare(strict_types=1);

namespace Atoolo\Deployment\Console\Command;

use Atoolo\Deployment\Service\Deployer;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'deployment:deploy',
    description: 'Executes all Deployer-Task to deploy '
        . 'the application to be production ready',
    aliases: ['feds:warm-up'],
)]
final class DeployCommand extends Command
{
    public function __construct(
        private readonly Deployer $deployer,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption(
            'context',
            'c',
            InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
            'Parameter for deployment tasks as key=value '
                . '(repeatable, repeated keys form a list)',
        );
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        $successful = $this->deployer->execute(
            $this->parseContext(
                array_filter(
                    (array) $input->getOption('context'),
                    is_string(...),
                ),
            ),
        );
        return $successful ? Command::SUCCESS : Command::FAILURE;
    }

    /**
     * @param array<string> $options
     * @return array<string, string|array<string>>
     */
    private function parseContext(array $options): array
    {
        $context = [];
        foreach ($options as $option) {
            $parts = explode('=', $option, 2);
            $key = $parts[0];
            $value = $parts[1] ?? '';
            if (!isset($context[$key])) {
                $context[$key] = $value;
            } else {
                $context[$key] = [...(array) $context[$key], $value];
            }
        }
        return $context;
    }
}
