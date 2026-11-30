<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['request_id', 'supplier_id', 'response_status'])]
class RequestRecipient extends Model
{
    use HasFactory;

    public const RESPONSE_INVITED = 'invited';

    public const RESPONSE_RESPONDED = 'responded';

    public const RESPONSE_DECLINED = 'declined';

    public function request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'request_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
}
