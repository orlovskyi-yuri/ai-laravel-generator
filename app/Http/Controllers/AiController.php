<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqService;

class AiController extends Controller
{
    protected GroqService $groq;

    public function __construct(GroqService $groq)
    {
        $this->groq = $groq;
    }

    /**
     * Show input form.
     */
    public function index()
    {
        return view('form');
    }

    /**
     * Generate product description via GroqService.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $prompt = "Write a short, engaging product description in Ukrainian for: " . $request->input('title');

        try {
            $description = $this->groq->generateDescription($prompt);
        } catch (\Throwable $e) {
            // Log error and return friendly message
            \Log::error('Groq error: ' . $e->getMessage());
            return back()->withErrors(['api' => 'Error generating description. Please try again later.']);
        }

        return view('result', ['result' => $description]);
    }
}
