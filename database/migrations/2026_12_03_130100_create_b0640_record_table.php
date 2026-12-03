<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0640_record', function (Blueprint $table) {
            $table->id();
            $table->string('matter_code');
            $table->date('opened_on')->nullable();
            $table->decimal('hours_logged', 12, 2)->default(0);
            $table->date('due_on')->nullable();
            $table->text('matter_note')->nullable();
            $table->dateTime('window_start')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0640_record');
    }
};
