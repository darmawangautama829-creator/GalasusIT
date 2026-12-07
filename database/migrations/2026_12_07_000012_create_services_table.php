<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('services', function(Blueprint $table) {
  $table->id(); $table->string('name'); $table->string('category')->nullable(); $table->longText('description');
  $table->decimal('price',12,2)->nullable(); $table->string('image')->nullable(); $table->string('status')->default('Aktif');
  $table->timestamps();
 }); }
 public function down(): void { Schema::dropIfExists('services'); }
};
