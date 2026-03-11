<?php

namespace Aranus\MinaraChatbot\Console;

use Illuminate\Console\Command;

class InstallMinaraChatbot extends Command
{
    protected $signature = 'minara-chatbot:install';

    protected $description = 'Install Minara Chatbot package';

    public function handle(): int
    {
        $this->info('Installing Minara Chatbot...');

        $this->call('vendor:publish', ['--tag' => 'minara-chatbot-assets']);
        $this->call('vendor:publish', ['--tag' => 'minara-chatbot-config']);
        $this->call('vendor:publish', ['--tag' => 'minara-chatbot-views']);

        $this->call('migrate');

        $this->info('Minara Chatbot installed successfully!');
        return self::SUCCESS;
    }
}

