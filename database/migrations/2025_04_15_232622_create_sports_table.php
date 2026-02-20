<?php

use App\Enums\CategoryEnum;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('sports', function (Blueprint $table) {
      $table->id();
      $table->timestamps();
      $table->string('name');
      $table->string('description');
      $table->string('image')->nullable();
      $table->enum('category', array_map(fn($category) => $category->value, CategoryEnum::cases()))->default(CategoryEnum::ATHLETICS->value);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('sports');
  }
};
