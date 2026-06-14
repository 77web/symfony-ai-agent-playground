<?php

declare(strict_types=1);

use Nanaweb\SymfonyAiPlayground\MyRunner;

require __DIR__.'/vendor/autoload.php';

$platform = \Symfony\AI\Platform\Bridge\ClaudeCode\Factory::createPlatform();
$myRunner = new MyRunner($platform, 'haiku');
echo $myRunner->run('htmlspecialcharsについて教えて');
echo PHP_EOL;
