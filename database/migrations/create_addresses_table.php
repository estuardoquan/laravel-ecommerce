<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('model_id');
            $table->string('model_type');

            $table->decimal('latitude')->nullable();
            $table->decimal('longitude')->nullable();

            $table->string('city');
            $table->string('country');
            $table->string('line_1');
            $table->string('line_2')->nullable();
            $table->string('state');
            $table->string('zip_code')->nullable();

            $table->timestamps();

            $table->index(['model_id', 'model_type'], 'addresses_model_id_model_type_index');
        });

        Schema::create('model_has_addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id');

            $table->unsignedBigInteger('model_id');
            $table->string('model_type');

            $table->foreign('address_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnDelete();

            $table->index(['model_id', 'model_type'], 'model_has_addresses_model_id_model_type_index');

            $table->primary(['address_id', 'model_id', 'model_type'], 'model_has_addresses_address_model_type_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_has_addresses');
        Schema::dropIfExists('addresses');
    }
};
