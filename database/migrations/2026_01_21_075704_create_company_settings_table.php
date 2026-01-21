<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('JKK INTERNATIONAL AFRICA LTD');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('logo_path')->nullable();

            $table->string('bank_name')->nullable();
            $table->string('bank_account_1')->nullable();
            $table->string('bank_account_2')->nullable();
            $table->string('swift_code')->nullable();

            $table->decimal('default_vat_rate', 6, 2)->default(18.00);
            $table->string('default_prefix')->default('JKK');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};
