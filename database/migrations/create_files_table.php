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
        Schema::create('files', function (Blueprint $table) {
            $table->id();

            $table->string('client_original_name')->unique();
            $table->string('path');

            $table->timestamps();
        });

        Schema::create('model_has_files', function (Blueprint $table) {
            $table->unsignedBigInteger('file_id');

            $table->unsignedBigInteger('model_id');
            $table->string('model_type');

            $table->index(['model_id', 'model_type'], 'model_has_files_model_id_model_type_index');

            $table->foreign('file_id')
                ->references('id')
                ->on('files')
                ->cascadeOnDelete();

            $table->primary(['file_id', 'model_id', 'model_type'], 'model_has_files_file_model_type_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('model_has_files');
    }
};
