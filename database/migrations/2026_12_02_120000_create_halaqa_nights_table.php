<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('halaqa_nights', function (Blueprint $table) {
            $table->id();
            $table->string('circle_name');
            $table->string('book_name');
            $table->string('host_name');
            $table->date('next_on')->nullable();
            $table->boolean('after_isha')->default(false);
            $table->unsignedInteger('seats')->default(0);
            $table->text('topic')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('halaqa_nights');
    }
};
