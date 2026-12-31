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
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->string('asset_name');
            $table->string('maintenance_type')->default('repair');
            $table->text('description');
            $table->decimal('cost', 10, 2)->default(0);
            $table->string('status')->default('scheduled')->index();
            $table->date('scheduled_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->string('service_provider')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
