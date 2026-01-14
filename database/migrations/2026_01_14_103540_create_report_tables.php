<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    // The Container for the Week
    Schema::create('weekly_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->date('week_start');
        $table->date('week_end');
        $table->longText('summary')->nullable(); // AI Output
        $table->string('status')->default('draft'); // draft, generated, sent
        $table->timestamps();
    });

    // The Random Tasks
    Schema::create('daily_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('weekly_report_id')->constrained()->onDelete('cascade');
        $table->text('content'); // "Fixed bug", "Called client"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_tables');
    }
};
