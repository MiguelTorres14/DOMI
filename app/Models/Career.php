<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model {
    protected $fillable = ['name', 'school_id'];
    public function school() { return $this->belongsTo(School::class); }
    public function subjects() { return $this->belongsToMany(Subject::class)->withPivot('semester')->withTimestamps(); }
    public function users() { return $this->hasMany(User::class); }
}
