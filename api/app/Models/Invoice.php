<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'freelancer_id',
        'client_id',
        'due_date',
        'status',
        'amount',
        'stripe_payment_intent_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function lineItems()
    {
        return $this->hasMany(InvoiceLineItem::class);
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->role === 'admin') return $query;

        return $query->where('client_id', $user->id)
            ->orWhere('freelancer_id', $user->id);
    }
}
