<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('tracking_token', 40)->nullable()->unique();
        });

        foreach (DB::table('tickets')->get() as $ticket) {
            DB::table('tickets')->where('id', $ticket->id)->update([
                'tracking_token' => Str::random(40),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('tracking_token');
        });
    }
};