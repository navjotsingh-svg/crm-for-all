<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BotFlow;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\BotOption;
use App\Models\Website;
use App\Services\TwilioService;
use OpenAI;

class ChatController extends Controller
{

    protected $twilio;

    public function __construct(TwilioService $twilio)
    {
        $this->twilio = $twilio;
    }
    
    public function start(Request $request)
    {
        $website = Website::where('widget_key', $request->website_key)->firstOrFail();
        // session
        $session = ChatSession::firstOrCreate(
            ['session_id' => uniqid('sess_')],
            ['company_id' => $website->company_id],
            ['website_id' => $website->id]
        );

        // default start flow
        $flow = BotFlow::with('options')
        ->where('website_id', $website->id)
        ->where('is_start', true)
        ->firstOrFail();

        ChatMessage::create([
            'session_id' => $session->id,
            'company_id' => $website->company_id,
            'sender' => 'bot',
            'message' => $flow->question
        ]);

        return response()->json([
            'session_id' => $session->session_id,
            'question' => $flow->question,
            'options' => $flow->options->map(function ($option) {
                return [
                    'id' => $option->id,
                    'text' => $option->option_text,
                    'next_flow_id' => $option->next_flow_id
                ];
            })
        ]);
    }

    public function reply(Request $request)
    {
        $session = ChatSession::where('session_id', $request->session_id)->firstOrFail();
        ChatMessage::create([
            'session_id' => $session->id,
            'company_id' => $session->company_id,
            'sender' => 'user',
            'message' => $request->user_message
        ]);

        if(isset($request->flow_id)){
            $flow = BotFlow::with('options')->findOrFail($request->flow_id);
            if (!$request->flow_id) {
                return response()->json([
                    'question' => 'Thank you. This conversation has ended.',
                    'options' => []
                ]);
            }
            ChatMessage::create([
                'session_id' => $session->id,
                'sender' => 'bot',
                'company_id' => $session->company_id,
                'message' => $flow->question
            ]);
            return response()->json([
                'question' => $flow->question,
                'options' => $flow->options->map(function ($opt) {
                    return [
                        'id' => $opt->id,
                        'text' => $opt->option_text,
                        'next_flow_id' => $opt->next_flow_id
                    ];
                })
            ]);

        } else {

            $aiReply = $this->askChatGPT(
                $request->website_key,
                $request->user_message,
                $session->company_id,
                $session->id
            );

            return response()->json([
                'reply' => $aiReply,
                'options' => []
            ]);


        }
    }

    public function whatsApp(request $request){

        // $from = $request->input('From');
        // $body = $request->input('Body');

        // ChatMessage::create([
        //         'session_id' => $from,
        //         'sender' => 'bot',
        //         'company_id' => 1,
        //         'message' => $body
        //     ]);
        
        $message = $this->twilio->sendWhatsAppMessage(
            "+919988898758",
            "test chat bot from navjot",
            "HXb2e0ab44c26d1a1d815130e581f09749",
            ["1" => "12/1", "2" => "3pm"]
        );

        return response()->json([
            'status' => 'success',
            'sid' => $message->sid
        ]);

    }

    public function askChatGPT($websiteKey, $message, $company_id, $session_id)
    {
        $client = $client = OpenAI::client(config('services.openai.key'));

        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful assistant for a SaaS website.'
                ],
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ],
        ]);

        ChatMessage::create([
            'session_id' => $session_id,
            'sender' => 'bot',
            'company_id' => $company_id,
            'message' => $response->choices[0]->message->content
        ]);

        return $response->choices[0]->message->content;
    }
}
