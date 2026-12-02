<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debtors', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('lname');
            $table->string('barangay');
            $table->string('town');
            $table->string('province');
            $table->string('email')->unique();
            $table->string('cell_no', 12);
            $table->string('reference');
            $table->string('reference_no', 12);
            $table->string('occupation');
            $table->decimal('credit_limit', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debtors');
    }
};
