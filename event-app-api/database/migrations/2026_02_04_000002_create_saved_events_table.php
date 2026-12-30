<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('saved_events')) {
            Schema::create('saved_events', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('userId');
                $table->unsignedBigInteger('eventId');
                $table->timestamps();

                $table->unique(['userId', 'eventId']);
                $table->index('userId');
                $table->index('eventId');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_events');
    }
};
