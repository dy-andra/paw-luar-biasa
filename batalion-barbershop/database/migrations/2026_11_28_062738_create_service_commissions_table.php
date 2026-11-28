<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                ->unique()
                ->constrained('services')
                ->restrictOnDelete();
            $table->decimal('commission_amount', 12, 2);
            $table->foreignId('updated_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_commissions');
    }
};
