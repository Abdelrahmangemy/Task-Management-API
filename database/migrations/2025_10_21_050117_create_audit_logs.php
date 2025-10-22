<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action'); // created, updated, deleted
            $table->string('entity'); // Task, User, etc.
            $table->unsignedBigInteger('entity_id');
            $table->json('changes')->nullable(); // Store before/after values
            $table->timestamp('timestamp');

            $table->index(['entity', 'entity_id']);
            $table->index('user_id');
            $table->index('timestamp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
