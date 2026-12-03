<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0543_record', function (Blueprint $table) {
            $table->id();
            $table->string('member_code');
            $table->unsignedInteger('points_balance')->default(0);
            $table->date('joined_on')->nullable();
            $table->text('field_note')->nullable();
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0543_record');
    }
};
