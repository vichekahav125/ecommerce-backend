<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('order_number')->unique()->nullable()->after('user_id');
            $table->string('phone')->nullable()->after('status');
            $table->string('address')->nullable()->after('phone');
            $table->string('payment_method')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['order_number', 'phone', 'address', 'payment_method']);
        });
    }
};
