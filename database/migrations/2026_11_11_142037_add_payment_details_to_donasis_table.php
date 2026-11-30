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
        Schema::table('donasis', function (Blueprint $table) {
            $table->string('midtrans_va_number')->nullable()->after('midtrans_snap_token');
            $table->string('midtrans_bill_code')->nullable()->after('midtrans_va_number');
            $table->text('midtrans_payment_url')->nullable()->after('midtrans_bill_code');
            $table->text('midtrans_qr_url')->nullable()->after('midtrans_payment_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donasis', function (Blueprint $table) {
            $table->dropColumn([
                'midtrans_va_number',
                'midtrans_bill_code',
                'midtrans_payment_url',
                'midtrans_qr_url',
            ]);
        });
    }
};
