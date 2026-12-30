<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'website',
        'address',
        'description',
        'logo',
        'status',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_user')
            ->withPivot(['organization_role', 'is_active'])
            ->withTimestamps();
    }

    public function activeUsers(): BelongsToMany
    {
        return $this->users()->wherePivot('is_active', true);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function websiteConnection()
    {
        return $this->hasOne(WebsiteConnection::class);
    }

    public function aiSetting()
    {
        return $this->hasOne(OrganizationAISetting::class);
    }

    public function whatsappConnection()
    {
        return $this->hasOne(WhatsAppConnection::class);
    }

    public function messengerConnection()
    {
        return $this->hasOne(MessengerConnection::class);
    }

    public function instagramConnection()
    {
        return $this->hasOne(InstagramConnection::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function aiTrainingExamples(): HasMany
{
    return $this->hasMany(OrganizationAITrainingExample::class);
}

public function aiKnowledgeEntries(): HasMany
{
    return $this->hasMany(OrganizationAIKnowledgeEntry::class);
}

}
