<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    use HasFactory;

    // This allows us to save data to any column without defining them one by one
    protected $guarded = [];

    /**
     * Relationship: A Weekly Report has many Daily Logs.
     * This links the 'weekly_reports' table to the 'daily_logs' table.
     */
    public function logs()
    {
        return $this->hasMany(DailyLog::class);
    }
}