<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            $table->string('number')->unique();     // e.g., HN/182/25
            $table->string('prefix');               // e.g., HN
            $table->date('date');

            $table->string('to_label');             // "TO: AFRAA"
            $table->string('attn')->nullable();     // ATTN
            $table->string('ref')->nullable();      // REF

            $table->enum('currency', ['USD', 'RWF', 'EUR'])->default('USD');

            $table->boolean('vat_enabled')->default(true);
            $table->decimal('vat_rate', 6, 2)->default(18.00);

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('vat_amount', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);

            $table->text('amount_in_words')->nullable();

            $table->enum('status', [
                'draft',
                'pending_approval',
                'approved',
                'sent',
                'accepted',
                'rejected',
                'expired'
            ])->default('draft');

            $table->timestamp('locked_at')->nullable(); // lock after approval

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
