<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ChatService
{
    protected $products;

    public function __construct(ProductAnalyticsService $products)
    {
        $this->products = $products;
    }

    // Main chat method
    public function reply($message)
    {
        $apiKey = config('ai.api_key');

        // No API key yet
        if (! is_string($apiKey) || trim($apiKey) === '') {
            return [
                'reply' => 'Groq is not configured yet. Add GROQ_API_KEY to your .env file, then try again.',
            ];
        }

        $messages = [];

        // System prompt
        $messages[] = [
            'role' => 'system',
            'content' => 'You are a simple shop assistant. Use tools to get real data from the database. Answer in one short sentence. Example: "You have 15 products."',
        ];

        // User question
        $messages[] = [
            'role' => 'user',
            'content' => trim($message),
        ];

        $baseUrl = rtrim(config('ai.base_uri'), '/');
        // Support both "https://api.groq.com/..." and "api.groq.com/..."
        if (! str_starts_with($baseUrl, 'http')) {
            $baseUrl = 'https://'.$baseUrl;
        }

        // AI may ask for tools a few times
        for ($round = 0; $round < 5; $round++) {
            $response = Http::withToken($apiKey)
                ->timeout((int) config('ai.request_timeout', 30))
                ->post($baseUrl.'/chat/completions', [
                    'model' => config('ai.chat_model', 'openai/gpt-oss-20b'),
                    'messages' => $messages,
                    'tools' => $this->tools(),
                    'tool_choice' => 'auto',
                ]);

            if (! $response->successful()) {
                $error = data_get($response->json(), 'error.message');

                return [
                    'reply' => $error ? 'Groq error: '.$error : 'Groq request failed. Check GROQ_API_KEY.',
                ];
            }

            $choice = $response->json('choices.0.message');
            $toolCalls = $choice['tool_calls'] ?? [];

            // No tool needed — return the text answer
            if (count($toolCalls) === 0) {
                $content = trim((string) ($choice['content'] ?? ''));

                if ($content === '') {
                    $content = 'I could not generate an answer. Please try again.';
                }

                return [
                    'reply' => $content,
                ];
            }

            // Save assistant tool request into chat history
            $messages[] = [
                'role' => 'assistant',
                'content' => $choice['content'] ?? null,
                'tool_calls' => $toolCalls,
            ];

            // Run each tool in PHP, then send result back to AI
            foreach ($toolCalls as $toolCall) {
                $name = $toolCall['function']['name'] ?? '';
                $argumentsJson = $toolCall['function']['arguments'] ?? '{}';
                $arguments = json_decode($argumentsJson, true);

                if (! is_array($arguments)) {
                    $arguments = [];
                }

                $result = $this->runTool($name, $arguments);

                $messages[] = [
                    'role' => 'tool',
                    'tool_call_id' => $toolCall['id'] ?? '',
                    'content' => json_encode($result),
                ];
            }
        }

        return [
            'reply' => 'I could not finish answering. Please try a simpler question.',
        ];
    }

    // Tools the AI can choose
    private function tools()
    {
        return [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'count_products',
                    'description' => 'Get total number of products.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'total_stock',
                    'description' => 'Get total stock of all products.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'list_products',
                    'description' => 'List all products with name, price, and stock.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'cheapest_product',
                    'description' => 'Get the cheapest product.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'expensive_product',
                    'description' => 'Get the most expensive product.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'out_of_stock_products',
                    'description' => 'Get products that are out of stock.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'product_detail',
                    'description' => 'Find one product by name.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'name' => [
                                'type' => 'string',
                                'description' => 'Product name, for example Laptop',
                            ],
                        ],
                        'required' => ['name'],
                    ],
                ],
            ],
        ];
    }

    // Run the selected tool against the database
    private function runTool($name, $arguments)
    {
        if ($name === 'count_products') {
            return $this->products->count();
        }

        if ($name === 'total_stock') {
            return $this->products->totalStock();
        }

        if ($name === 'list_products') {
            return $this->products->listProducts();
        }

        if ($name === 'cheapest_product') {
            return $this->products->cheapest();
        }

        if ($name === 'expensive_product') {
            return $this->products->expensive();
        }

        if ($name === 'out_of_stock_products') {
            return $this->products->outOfStock();
        }

        if ($name === 'product_detail') {
            $productName = '';

            if (isset($arguments['name'])) {
                $productName = (string) $arguments['name'];
            }

            return $this->products->findByName($productName);
        }

        return [
            'error' => 'Unknown tool: '.$name,
        ];
    }
}
