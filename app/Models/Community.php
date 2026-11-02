<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Community extends Model
{
    use HasFactory;
    protected $fillable = ['name'];
    public $timestamps = false;
    public function posts(): HasMany
    {
        return $this->hasMany(Community_post::class);   
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'communities_members', 'community_id');
    }
}
