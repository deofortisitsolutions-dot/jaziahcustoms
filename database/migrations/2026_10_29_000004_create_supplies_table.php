<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('supplies', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('sku')->nullable()->unique(); $t->string('category')->nullable(); $t->string('unit')->default('piece'); $t->decimal('reorder_level', 12, 3)->default(0); $t->decimal('unit_cost', 12, 2)->default(0); $t->boolean('active')->default(true); $t->timestamps(); }); } public function down(): void { Schema::dropIfExists('supplies'); } };
