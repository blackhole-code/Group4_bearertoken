<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $fillable = ['project_name', 'department_id'];

    public function department() { return $this->belongsTo(Department::class); }
}
