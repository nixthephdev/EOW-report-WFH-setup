<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use HasFactory;

    // Allows us to save data to any column (like 'content') safely
    protected $guarded = [];

    /**
     * Relationship: A Daily Log belongs to a Weekly Report.
     * This links the 'daily_logs' table back to the 'weekly_reports' table.
     */
    public function report()
    {
        return $this->belongsTo(WeeklyReport::class);
    }
}