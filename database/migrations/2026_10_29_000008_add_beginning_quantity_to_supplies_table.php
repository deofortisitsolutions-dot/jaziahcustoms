<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('supplies', function (Blueprint $table) {
            $table->decimal('beginning_quantity', 12, 3)->default(0)->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('supplies', function (Blueprint $table) {
            $table->dropColumn('beginning_quantity');
        });
    }
};
