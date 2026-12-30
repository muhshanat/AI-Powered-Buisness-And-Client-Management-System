<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationAISetting extends Model
{
    protected $table = 'organization_ai_settings';

    protected $fillable = [
        'organization_id',
        'provider',
        'provider_mode',
        'assistant_name',
        'welcome_message',
        'instructions',
        'response_language',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}