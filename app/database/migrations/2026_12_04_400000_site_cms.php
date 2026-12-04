<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Personalização de cada módulo na landing (texto, funcionalidades, visibilidade). Sem linha = conteúdo original.
        Schema::create('site_modules', function (Blueprint $t) {
            $t->string('module', 30)->primary();
            $t->string('tag', 220)->nullable();
            $t->json('items')->nullable();            // [[titulo, texto], ...]
            $t->boolean('visible')->default(true);
            $t->timestamps();
        });
        // Imagens enviadas pelo super admin: por módulo (capturas) ou module nulo = imagens do topo da página.
        Schema::create('site_images', function (Blueprint $t) {
            $t->id();
            $t->string('module', 30)->nullable()->index();
            $t->string('path', 250);
            $t->string('mime', 40);
            $t->string('caption', 160)->nullable();
            $t->timestamp('createdAt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_images');
        Schema::dropIfExists('site_modules');
    }
};
