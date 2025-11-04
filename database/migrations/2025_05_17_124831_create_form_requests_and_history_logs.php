<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormRequestsAndHistoryLogs extends Migration
{
    public function up()
    {
        // Form Requests Table
        Schema::create('form_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained('security_cards')->onDelete('cascade');
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('from_location')->constrained('locations')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // History Logs Table
        Schema::create('history_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained('security_cards')->onDelete('cascade');
            $table->string('old_code');
            $table->string('new_code');
            $table->foreignId('old_location_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('new_location_id')->constrained('locations')->onDelete('cascade');
            $table->foreignId('changed_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('form_requests');
        Schema::dropIfExists('history_logs');
    }
}
