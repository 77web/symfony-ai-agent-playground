<?php

declare(strict_types=1);

namespace Nanaweb\SymfonyAiPlayground;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class PHPAssistantCommand extends Command
{
    public function __construct(
        private MyAgent $myRunner,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('php-assistant')
            ->setDescription('Run the PHP Assistant')
            ->addArgument('instruction', InputArgument::REQUIRED, 'Question to ask the PHP Assistant')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $result = $this->myRunner->run($input->getArgument('instruction'));

        $output->writeln($result);

        return Command::SUCCESS;
    }
}
