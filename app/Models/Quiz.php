<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    public function teacher()
{
    return $this->belongsTo(User::class, 'teacher_id');
}

public function questions()
{
    return $this->hasMany(Question::class);
}

protected $fillable = [
    'teacher_id',
    'title',
    'description',
    'timer'
];
}
