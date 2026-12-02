<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debtor_id')->constrained();
            $table->string('type');
            $table->decimal('principal', 10, 2);
            $table->integer('terms');
            $table->float('interest_rate');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status');
            $table->date('release_date');
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
