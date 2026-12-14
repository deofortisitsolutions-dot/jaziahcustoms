<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('inventory_movements', function (Blueprint $t) { $t->id(); $t->foreignId('supply_id')->constrained()->cascadeOnDelete(); $t->enum('type', ['stock_in','stock_out','adjustment_in','adjustment_out']); $t->decimal('quantity', 12, 3); $t->decimal('unit_cost', 12, 2)->default(0); $t->string('reference')->nullable(); $t->text('notes')->nullable(); $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $t->timestamps(); $t->index(['supply_id','type']); }); } public function down(): void { Schema::dropIfExists('inventory_movements'); } };
