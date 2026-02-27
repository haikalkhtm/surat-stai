<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tanda_tangans', function (Blueprint $table) {
            $table->string('file_qr_code')->nullable()->after('file_tanda_tangan');
        });
    }

    public function down()
    {
        Schema::table('tanda_tangans', function (Blueprint $table) {
            $table->dropColumn('file_qr_code');
        });
    }
};
