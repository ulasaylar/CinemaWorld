<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('hall_id')->nullable()->after('showtime_id');
        });
        
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('hall_id', 'fk_halls_hall_id')
                  ->references('hall_id')
                  ->on('halls')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign('fk_halls_hall_id');
            $table->dropColumn('hall_id');
        });
    }
};