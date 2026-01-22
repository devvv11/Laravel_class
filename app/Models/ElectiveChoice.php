<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectiveChoice extends Model
{
    use HasFactory;

    protected $table = 'elective_choice'; // Specify the table name

    protected $fillable = ['name', 'email', 'enrollment_no', 'elective_subject'];
}
