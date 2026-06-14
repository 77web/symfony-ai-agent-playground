<?php

declare(strict_types=1);

use Nanaweb\SymfonyAiPlayground\MyAgent;
use Nanaweb\SymfonyAiPlayground\PHPAssistantCommand;
use Symfony\AI\Platform\Bridge\ClaudeCode\Factory;
use Symfony\AI\Platform\PlatformInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

$container = new ContainerBuilder();

$container->register('platform', PlatformInterface::class)
    ->setFactory([Factory::class, 'createPlatform'])
    ->setPublic(false);

$container->register(MyAgent::class)
    ->setArguments([new Reference('platform'), 'haiku'])
    ->setPublic(false);

$container->register(PHPAssistantCommand::class)
    ->setArguments([new Reference(MyAgent::class)])
    ->setPublic(true);

return $container;
