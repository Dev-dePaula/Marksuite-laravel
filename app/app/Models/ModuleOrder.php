<?php

namespace App\Models;

class ModuleOrder extends TenantModel
{
    protected $table = 'module_orders';
    protected $hidden = ['tenantId', 'updatedAt', 'proofPath', 'payTokenHash'];
    protected $appends = ['hasProof'];

    protected function casts(): array
    {
        return ['items' => 'array', 'total' => 'float', 'proofAt' => 'datetime', 'paidAt' => 'datetime'];
    }

    public function getHasProofAttribute(): bool { return !empty($this->proofPath); }

    public function moduleKeys(): array { return array_column($this->items ?? [], 'module'); }
}
