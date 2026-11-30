<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['supplier_id', 'admin_id', 'sanction_type', 'reason', 'start_date', 'end_date', 'status'])]
class SupplierSanction extends Model
{
    use HasFactory;

    public const TYPE_WARNING = 'warning';

    public const TYPE_SUSPENSION = 'suspension';

    public const TYPE_BAN = 'ban';

    public const TYPE_REACTIVATION = 'reactivation';

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
