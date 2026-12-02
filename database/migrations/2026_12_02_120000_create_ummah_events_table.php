<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ummah_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->string('kind');
            $table->dateTime('meets_on')->nullable();
            $table->string('masjid_name');
            $table->unsignedInteger('expected')->default(0);
            $table->boolean('confirmed')->default(false);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ummah_events');
    }
};
