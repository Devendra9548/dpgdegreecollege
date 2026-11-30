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
    Schema::create('admission_enquiries', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('phone', 15);
        $table->string('city');
        $table->string('course');
        $table->string('ip_address', 45)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('admission_enquiries');
}
};
