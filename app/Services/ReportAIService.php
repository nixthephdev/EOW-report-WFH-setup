<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class ReportAIService
{
    public function generateReport($logs)
    {
        // Convert array of logs into a single text block
        $logText = $logs->pluck('content')->implode("\n- ");

        $prompt = "
        Here is a list of tasks I did this week:
        - $logText

        Please act as a professional project manager. Summarize these tasks into a Weekly Report.
        Format the output using HTML tags (<h3> for headings, <ul>/<li> for lists, <p> for text).
        Do NOT include <html> or <body> tags, just the content.
        
        Sections required:
        1. Executive Summary
        2. Key Accomplishments
        3. Next Week's Plan
        ";

        $result = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo', // or 'gpt-4o' if you have access
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        return $result->choices[0]->message->content;
    }
}