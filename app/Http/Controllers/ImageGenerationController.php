<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeneratePromptRequest;
use App\Services\OpenAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImageGenerationController extends Controller
{

    public function __construct(private OpenAiService $openAiService)
    {
        
    }

    public function index()
    {
        // Logic to list all generated images
    }

    public function store(GeneratePromptRequest $request)
    {
        $user = $request->user();
        $image = $request->file('image');

        $originalName = $image->getClientOriginalName();
        $sanitizedname = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME)); // someting.png => sometin.png => sometin.png
        $extension = $image->getClientOriginalExtension();
        $safeFilename = $sanitizedname . '_' . Str::random(10) . $extension;

        $imagepath = $image->storeAs('uploads/images', $safeFilename, 'public');

        $GeneratedPrompt = $this->openAiService->generatePromptFromImage($image);

        $imageGeneration = $user->imageGenerations()->create([
            'image_path' => $imagepath,
            'generated_prompt' => $GeneratedPrompt,
            'original_filename' => $originalName,
            'file_size' => $image->getSize(),
            'mime_type' => $image->getMimeType(),
        ]);

        return response()->json($imageGeneration, 201);
    }


}
