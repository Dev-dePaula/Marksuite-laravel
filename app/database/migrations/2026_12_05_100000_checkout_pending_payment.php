<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Empresa criada pelo checkout público: existe, mas ninguém entra até o pagamento ser confirmado.
        Schema::table('tenants', fn (Blueprint $t) => $t->boolean('pendingPayment')->default(false));
        // Link de pagamento sem login: guardamos só o hash do token (o token vai no email do cliente).
        Schema::table('module_orders', fn (Blueprint $t) => $t->string('payTokenHash', 64)->nullable()->unique());
    }

    public function down(): void
    {
        Schema::table('module_orders', fn (Blueprint $t) => $t->dropColumn('payTokenHash'));
        Schema::table('tenants', fn (Blueprint $t) => $t->dropColumn('pendingPayment'));
    }
};
