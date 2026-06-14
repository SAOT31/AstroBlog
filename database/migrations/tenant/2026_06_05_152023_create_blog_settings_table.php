<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id');
            $table->string('primary_color')->default('#3b82f6');
            $table->string('bg_color')->default('#ffffff');
            $table->string('text_color')->default('#1f2937');
            $table->string('accent_color')->default('#2563eb');
            $table->string('font_family')->default('Inter');
            $table->text('author_bio')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('avatar_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_settings');
    }
};
