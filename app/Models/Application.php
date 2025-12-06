<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $table = "applications";

 
    public $timestamps = false;

    protected $fillable = [
        "scholarship_id",
        "student_id",
        "student_username",
        "status"
    ];

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class, "scholarship_id");
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, "student_id");
    }
}
