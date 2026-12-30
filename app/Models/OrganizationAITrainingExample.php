<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationAITrainingExample extends Model
{
    protected $table = 'organization_ai_training_examples';

    protected $fillable = [
        'organization_id',
        'question',
        'answer',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}