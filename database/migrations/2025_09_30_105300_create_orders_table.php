<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('file_path');
            $table->enum('service_type', ['print', 'fotocopy', 'foto']);
            $table->enum('color', ['bw', 'color']);
            $table->enum('paper_size', ['A4', 'A3', 'F4']);
            $table->integer('copies')->default(1);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'processing', 'done'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
