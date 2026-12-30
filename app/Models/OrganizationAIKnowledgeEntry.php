<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationAIKnowledgeEntry extends Model
{
    protected $table = 'organization_ai_knowledge_entries';

    protected $fillable = [
        'organization_id',
        'title',
        'content',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}