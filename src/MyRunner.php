<?php

declare(strict_types=1);

namespace Nanaweb\SymfonyAiPlayground;

use Symfony\AI\Agent\Agent;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\AI\Platform\PlatformInterface;
use Symfony\AI\Platform\Result\TextResult;

class MyRunner
{
    private Agent $agent;

    public function __construct(
        PlatformInterface $platform,
        string $model,
    ) {
        $this->agent = new Agent(
            $platform,
            $model,
        );
    }

    public function run(string $input): string
    {
        $messages = new MessageBag(
            Message::forSystem('あなたはPHPについてよく知っているアシスタントです。https://php.net/manual のみを参照して質問に答えてください。回答がわからない場合は推測せずにわからないと答えてください。質問には日本語で答えてください。'),
            Message::ofUser($input),
        );
        $result = $this->agent->call(new MessageBag(...$messages));

        $resultContent = $result->getContent();

        //dump($resultContent);
        $output = $resultContent;

        if (\is_array($resultContent)) {
            foreach ($resultContent as $result) {
                if ($result instanceof TextResult) {
                    $output = $result->getContent();
                }

            }
        }

        return $output;
    }
}
