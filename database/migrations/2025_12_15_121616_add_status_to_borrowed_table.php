<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('borrows', function (Blueprint $table) {
        if (!Schema::hasColumn('borrows', 'status')) {
            $table->enum('status', ['pending', 'approved', 'returned', 'rejected'])
                  ->default('pending')
                  ->after('returned_at');
        }
    });
}

public function down()
{
    Schema::table('borrows', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}

};
