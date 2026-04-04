<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = [
        'name',
        'owner_id',
    ];
    public function users()
    {
        return $this->belongsToMany(User::class, 'workspace_owners')->withPivot('role');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
