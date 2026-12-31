
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_addresses', function (Blueprint $table) {

            $table->id();

            // Relacionamento com o cliente
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            // Identificação do endereço
            $table->string('label', 50)
                ->default('Residencial');

            // Dados do endereço
            $table->string('postal_code', 8);
            $table->string('street', 200);
            $table->string('number', 20);
            $table->string('complement', 100)->nullable();
            $table->string('neighborhood', 100);
            $table->string('city', 100);
            $table->char('state', 2);
            $table->string('reference', 200)->nullable();

            // Endereço principal
            $table->boolean('is_default')->default(false);

            $table->timestamps();

            // Índices
            $table->index(['customer_id', 'is_default']);
            $table->index('postal_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
