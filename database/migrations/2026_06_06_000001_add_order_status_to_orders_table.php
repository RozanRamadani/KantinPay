<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_status')->default('PENDING')->after('payment_status');
        });

        // Update existing paid orders to PENDING status
        DB::table('orders')
            ->where('payment_status', 'paid')
            ->whereNull('order_status')
            ->orWhere('order_status', '')
            ->update(['order_status' => 'PENDING']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_status');
        });
    }
};
