<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BotFlow;
use App\Models\BotOption;

class BotFlowSeeder extends Seeder
{
    public function run()
    {
        $flow1 = BotFlow::create([
    'company_id' => 1,
    'website_id' => 1,
    'question' => 'Hello! What do you want to know?',
    'is_start' => true
]);

$flow2 = BotFlow::create([
    'company_id' => 1,
    'website_id' => 1,
    'question' => 'Here is info about Pricing. Which plan interests you?',
]);

$flow3 = BotFlow::create([
    'company_id' => 1,
    'website_id' => 1,
    'question' => 'Do you want support via Email or Call?',
]);

// Flow1 options
BotOption::create(['bot_flow_id' => $flow1->id, 'option_text' => 'Pricing', 'next_flow_id' => $flow2->id]);
BotOption::create(['bot_flow_id' => $flow1->id, 'option_text' => 'Support', 'next_flow_id' => $flow3->id]);

// Flow2 options
BotOption::create(['bot_flow_id' => $flow2->id, 'option_text' => 'Basic', 'next_flow_id' => null]);
BotOption::create(['bot_flow_id' => $flow2->id, 'option_text' => 'Premium', 'next_flow_id' => null]);

// Flow3 options
BotOption::create(['bot_flow_id' => $flow3->id, 'option_text' => 'Email', 'next_flow_id' => null]);
BotOption::create(['bot_flow_id' => $flow3->id, 'option_text' => 'Call', 'next_flow_id' => null]);

    }
}
