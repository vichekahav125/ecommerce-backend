<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('checkout_sessions', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();
      $table->string('token')->unique();
      $table->text('payload');
      $table->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('checkout_sessions');
  }
};
