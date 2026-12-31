
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->string('sku', 50)->nullable()->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('promotional_price', 10, 2)->nullable();

            $table->string('image')->nullable();

            $table->unsignedInteger('stock')->default(0);
            $table->boolean('made_to_order')->default(true);
            $table->unsignedInteger('production_days')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
