<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name', 'email', 'phone', 'alternate_phone', 'business_name',
        'status', 'lead_score', 'lead_scored_at', 'stage', 'notes', 'project', 'budget', 'property_type',
        'source', 'lead_origin', 'utm_source', 'utm_medium', 'utm_campaign',
        'created_by', 'location', 'city', 'state', 'pincode',
        'user_id', 'company_id',
        'meta_lead_id', 'meta_form_id', 'meta_ad_name', 'meta_campaign_name', 'meta_payload',
        'whatsapp_message_id', 'whatsapp_payload',
        'sync_source', 'last_synced_at', 'capture_form_id',
    ];

    protected function casts(): array
    {
        return [
            'meta_payload' => 'array',
            'whatsapp_payload' => 'array',
            'last_synced_at' => 'datetime',
            'lead_scored_at' => 'datetime',
        ];
    }

    public function activityLogs()
    {
        return $this->hasMany(LeadActivityLog::class)->orderByDesc('created_at');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function calls()
    {
        return $this->hasMany(LeadCall::class);
    }

    public function visits()
    {
        return $this->hasMany(SiteVisit::class);
    }

    public function tasks()
    {
        return $this->hasMany(LeadTask::class);
    }

    public function leadNotes()
    {
        return $this->hasMany(LeadNote::class)->orderByDesc('created_at');
    }

    public function attachments()
    {
        return $this->hasMany(LeadAttachment::class)->orderByDesc('created_at');
    }
    public function dumpLead(){
        return $this->hasOne(DumpLead::class, 'lead_id'); 
    }

    public function captureForm()
    {
        return $this->belongsTo(LeadCaptureForm::class, 'capture_form_id');
    }
    public function isInDataPool(): bool
    {
        if ($this->relationLoaded('dumpLead')) {
            return $this->dumpLead !== null;
        }

        return $this->dumpLead()->exists();
    }
    public function getStatusClassAttribute(){
    return match($this->status){
        'Cold' => 'badge-cold',
        'Exploring' => 'badge-exploring',
        'Interested' => 'badge-interested',
        'Dead' => 'badge-dead',
        default => 'badge-secondary'
    };
}
}
