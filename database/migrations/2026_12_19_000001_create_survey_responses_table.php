<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 20)->unique();
            $table->string('commune_code', 10)->index();
            $table->string('commune_name', 100)->index();
            $table->string('daira_name', 100)->nullable();
            $table->unsignedTinyInteger('age')->index();
            $table->json('answers');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
    }
};
