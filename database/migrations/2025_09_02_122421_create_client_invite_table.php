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
        Schema::create('client_invite', function (Blueprint $table) {
            $table->id();
            $table->integer('invite_send_by')->default(0);
            $table->integer('invite_to_company_id')->default(0);
            $table->string('name', 50)->nullable();
            $table->string('email')->nullable();
            $table->integer('status')->default(0)->comment('0 = pending, 1= accept, 2 = reject');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_invite');
    }
};
