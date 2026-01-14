<!DOCTYPE html>
<html>
<head>
    <title>Weekly Report</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        h1 { border-bottom: 2px solid #007bff; padding-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Weekly Status Report</h1>
    <p><strong>Employee:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Week:</strong> {{ $report->week_start }} to {{ $report->week_end }}</p>
    <hr>
    
    {!! $report->summary !!}
</body>
</html>