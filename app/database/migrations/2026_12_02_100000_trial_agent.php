<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Teste de 7 dias criado pelo agente de vendas: contacto, canal dos avisos e controlo de envio (sem duplicar avisos). */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $t) {
            $t->string('contactPhone', 30)->nullable()->index();   // telefone indicado pelo cliente
            $t->string('agentChat', 30)->nullable()->index();      // número do WhatsApp da conversa (para onde vão os avisos)
            $t->string('source', 20)->nullable();                  // 'agente' | null (registo normal)
            $t->timestamp('trialNotice2At')->nullable();           // aviso "faltam 2 dias"
            $t->timestamp('trialNotice1At')->nullable();           // aviso "falta 1 dia"
            $t->timestamp('trialNotice0At')->nullable();           // proposta no dia do vencimento
        });
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('mustChangePassword')->default(false);     // palavra-passe temporária: troca obrigatória no 1.º acesso
        });
    }

    public function down(): void
    {
        Schema::table('tenants', fn (Blueprint $t) => $t->dropColumn(['contactPhone', 'agentChat', 'source', 'trialNotice2At', 'trialNotice1At', 'trialNotice0At']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('mustChangePassword'));
    }
};
