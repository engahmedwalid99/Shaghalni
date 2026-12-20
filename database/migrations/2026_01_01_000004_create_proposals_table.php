<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('freelancer_id')->constrained('users')->cascadeOnDelete();
            $table->text('cover_letter');
            $table->decimal('price', 10, 2);
            $table->unsignedSmallInteger('delivery_days');
            $table->string('status', 20)->default('pending'); // pending | accepted | rejected
            $table->timestamps();

            $table->unique(['project_id', 'freelancer_id']); // عرض واحد لكل مستقل على المشروع
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
