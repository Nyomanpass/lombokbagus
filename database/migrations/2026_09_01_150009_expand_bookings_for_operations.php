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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('booking_code')->nullable()->unique()->after('tour_id');
            $table->time('start_time')->nullable()->after('travel_date');
            $table->unsignedBigInteger('unit_price')->default(0)->after('guests');
            $table->unsignedBigInteger('discount')->default(0)->after('unit_price');
            $table->unsignedBigInteger('additional_fee')->default(0)->after('discount');
            $table->unsignedBigInteger('total_amount')->default(0)->after('additional_fee');
            $table->string('payment_status')->default('unpaid')->after('status');
            $table->string('pickup_location')->nullable()->after('payment_status');
            $table->text('admin_notes')->nullable()->after('notes');
            $table->timestamp('confirmed_at')->nullable()->after('admin_notes');
            $table->timestamp('completed_at')->nullable()->after('confirmed_at');
            $table->index(['travel_date', 'status']);
            $table->index(['payment_status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['travel_date', 'status']);
            $table->dropIndex(['payment_status', 'created_at']);
            $table->dropColumn([
                'user_id', 'booking_code', 'start_time', 'unit_price', 'discount',
                'additional_fee', 'total_amount', 'payment_status', 'pickup_location',
                'admin_notes', 'confirmed_at', 'completed_at',
            ]);
        });
    }
};
