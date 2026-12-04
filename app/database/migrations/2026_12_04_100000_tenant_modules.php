<?php

use App\Support\Modules;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tenants', fn (Blueprint $t) => $t->json('modules')->nullable());
        // Clientes já existentes mantêm tudo activo.
        DB::table('tenants')->update(['modules' => json_encode(Modules::keys())]);
    }

    public function down(): void
    {
        Schema::table('tenants', fn (Blueprint $t) => $t->dropColumn('modules'));
    }
};
