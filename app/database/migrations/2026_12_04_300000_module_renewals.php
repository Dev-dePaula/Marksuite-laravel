<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Validade mensal por módulo: {"fat":"2027-01-04 10:00:00"}. Módulo sem data = sem validade (clientes antigos / inserido à mão).
        Schema::table('tenants', fn (Blueprint $t) => $t->json('modulesExpiry')->nullable());
        Schema::table('module_orders', function (Blueprint $t) {
            $t->string('invoiceNumber', 30)->nullable()->unique();
            $t->timestamp('invoiceAt')->nullable();
        });
        // Evita enviar duas vezes o mesmo aviso de renovação.
        Schema::create('module_notices', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('tenantId')->index();
            $t->string('module', 30);
            $t->string('kind', 10);       // d7, d3, d1, d0
            $t->string('expiry', 20);     // data de validade a que o aviso se refere
            $t->timestamp('sentAt')->nullable();
            $t->unique(['tenantId', 'module', 'kind', 'expiry']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('module_notices');
        Schema::table('module_orders', fn (Blueprint $t) => $t->dropColumn(['invoiceNumber', 'invoiceAt']));
        Schema::table('tenants', fn (Blueprint $t) => $t->dropColumn('modulesExpiry'));
    }
};
