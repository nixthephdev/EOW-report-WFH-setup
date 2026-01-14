<?php

namespace App\Http\Controllers;

use App\Models\WeeklyReport;
use App\Models\DailyLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http; // ADD THIS LINE
use Barryvdh\DomPDF\Facade\Pdf;    // Need this for PDF

class WeeklyReportController extends Controller
{
    public function index()
    {
        $startOfWeek = Carbon::now()->startOfWeek()->format('Y-m-d');
        $endOfWeek = Carbon::now()->endOfWeek()->format('Y-m-d');

        $report = WeeklyReport::firstOrCreate(
            ['user_id' => auth()->id(), 'week_start' => $startOfWeek],
            ['week_end' => $endOfWeek, 'status' => 'draft']
        );

        $report->load('logs');
        return view('dashboard', compact('report'));
    }

    public function storeLog(Request $request, $reportId)
    {
        DailyLog::create([
            'weekly_report_id' => $reportId,
            'content' => $request->content
        ]);
        return back()->with('message', 'Task Logged!');
    }

    // --- NEW: AI GENERATION ---
    // --- UPDATED AI GENERATION (Works on your PHP version) ---
    public function generate($reportId)
    {
        $report = WeeklyReport::with('logs')->findOrFail($reportId);
        
        // 1. Prepare the tasks
        $tasks = $report->logs->pluck('content')->implode("\n- ");
        
        // 2. The Prompt
        $prompt = "
        I have a list of tasks I did this week:
        - $tasks
        
        Please act as a professional employee. Summarize these tasks into a Weekly Status Report.
        Format the output using simple HTML (<h3> for headers, <ul> for lists).
        Required sections: Executive Summary, Key Accomplishments, Challenges.
        ";

        // 3. Call OpenAI using Laravel's built-in HTTP tool
        $response = Http::withToken(env('OPENAI_API_KEY'))->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
        ]);

        // 4. Get the text from the response
        if ($response->successful()) {
            $summary = $response->json()['choices'][0]['message']['content'];
            
            $report->update(['summary' => $summary, 'status' => 'generated']);
            return back()->with('message', 'AI Report Generated!');
        } else {
            return back()->with('error', 'AI Error: ' . $response->body());
        }
    }

    // --- NEW: PDF DOWNLOAD ---
    public function downloadPdf($reportId)
    {
        $report = WeeklyReport::findOrFail($reportId);
        
        // Load the PDF view (we will create this next)
        $pdf = Pdf::loadView('pdf.report', compact('report'));
        
        return $pdf->download('weekly-report.pdf');
    }
}