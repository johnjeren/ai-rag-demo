<?php

namespace App\Console\Commands;

use Anthropic\Client;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:ask-claude')]
#[Description('Command description')]
class AskClaude extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $client = new Client(
            apiKey: getenv('ANTHROPIC_API_KEY') ?: 'my-anthropic-api-key'
        );
        $prompt = $this->ask('Enter your prompt for Claude:');
        
        $message = $client->messages->create(
            maxTokens: 1024,
            model: 'claude-haiku-4-5',
            messages: [
                ['role' => 'user', 'content' => $prompt]
            ]
        );
        
        $this->info($message->content[0]->text);
        
    }
}
