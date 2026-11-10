<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cookie_consents', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('session_id');
            $table->string('consent_type'); // 'accept', 'reject', 'custom'
            $table->json('preferences');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('session_id');
            $table->string('url');
            $table->string('page_title')->nullable();
            $table->integer('time_spent')->nullable(); // en secondes
            $table->string('referrer')->nullable();
            $table->json('user_preferences')->nullable();
            $table->timestamps();
        });

        Schema::create('user_interactions', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('session_id');
            $table->string('interaction_type'); // 'click', 'scroll', 'form_submit', etc.
            $table->string('element_id')->nullable();
            $table->string('page_url');
            $table->json('additional_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cookie_consents');
        Schema::dropIfExists('page_visits');
        Schema::dropIfExists('user_interactions');
    }
};
