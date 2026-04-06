<?php

namespace App\Services;

use Illuminate\Foundation\Console\UpCommand;
use Illuminate\Http\UploadedFile;
use OpenAI\Factory;

class OpenAiService
{
    public function generatePromptFromImage(UploadedFile $image): string
    {
        $imageData = base64_encode(file_get_contents($image->getPathname()));
        $mimeType = $image->getMimeType();

        $client = (new Factory())->withApiKey(config('services.openai.key'))->make();
        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => 'Analyze this image and generate a detailed, descriptive prompt that could be used to
                                    recreate a similar image with AI image generation tools. The prompt should
                                    be comprehensive, describing the visual elements, style, composition, lighting, colors, and any other
                                    relevant details. Make it detailed enough that someone could use it to create a similar image.
                                    You MUST preserve aspect ration exact as the original image has very close to it.'
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => 'data:' . $mimeType . ';base64,' . $imageData,
                            ]
                        ]
                    ],
                ],
            ],
        ]);

        return $response->choices[0]->message->content;
    }
}
