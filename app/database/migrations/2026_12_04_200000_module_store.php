<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Preço (Kz) de cada módulo, definido pelo super admin. Sem preço = ainda não está à venda.
        Schema::create('module_prices', function (Blueprint $t) {
            $t->string('module', 30)->primary();
            $t->decimal('price', 18, 2)->nullable();
            $t->timestamps();
        });
        // Dados de recebimento da MarkSuite (banco, titular, IBAN, instruções).
        Schema::create('platform_settings', function (Blueprint $t) {
            $t->string('key', 60)->primary();
            $t->text('value')->nullable();
        });
        Schema::create('module_orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('tenantId')->index();
            $t->unsignedBigInteger('userId')->nullable();
            $t->string('reference', 20)->nullable()->unique();
            $t->json('items');                       // [{module,label,price}] — preço gravado no momento da compra
            $t->decimal('total', 18, 2);
            $t->string('status', 20)->default('PENDENTE')->index(); // PENDENTE, COMPROVATIVO, PAGO, REJEITADO, CANCELADO
            $t->string('billName', 160);
            $t->string('billNif', 30);
            $t->string('billEmail', 190);
            $t->string('billPhone', 40)->nullable();
            $t->string('billAddress', 250)->nullable();
            $t->string('proofPath', 250)->nullable();
            $t->string('proofName', 160)->nullable();
            $t->timestamp('proofAt')->nullable();
            $t->string('note', 400)->nullable();     // motivo de rejeição / nota do super admin
            $t->timestamp('paidAt')->nullable();
            $t->string('confirmedBy', 190)->nullable();
            $t->timestamp('createdAt')->nullable();
            $t->timestamp('updatedAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('module_orders');
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('module_prices');
    }
};
