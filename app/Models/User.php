<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Carbon\Carbon;
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'points',
        'streak',
        'hearts',
        'last_activity_date',
        'school_id',
        'semester',
        'enrollment_date',
        'career_id'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'enrollment_date' => 'date',
    ];

    /**
     * Calcula el semestre automáticamente
     * basado en la fecha de ingreso.
     */
    public function getSemesterAttribute($value)
    {
        // Si es administrador, conserva el valor de BD
        if ($this->role === 'admin') {
            return $value;
        }

        // Si no tiene fecha de ingreso
        if (!$this->enrollment_date) {
            return $value;
        }

        // Calcular meses transcurridos
        $start = Carbon::parse($this->enrollment_date);
        $now = Carbon::now();

        $monthsPassed = $start->diffInMonths($now);

        // Un semestre equivale a seis meses
        $calculatedSemester = floor($monthsPassed / 6) + 1;

        // Máximo 12 semestres
        return min($calculatedSemester, 12);
    }

    // Relaciones

    public function topicProgress()
    {
        return $this->hasMany(TopicProgress::class);
    }

    public function subjectProgress()
    {
        return $this->hasMany(SubjectProgress::class);
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }

    public function rewards()
    {
        return $this->belongsToMany(Reward::class)->withTimestamps();
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function career()
    {
        return $this->belongsTo(Career::class);
    }

    public function files()
    {
        return $this->hasMany(StudentFile::class);
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\VerifyEmailNotification);
    }
}
