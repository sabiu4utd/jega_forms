<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'surname',
        'firstname',
        'othername',
        'dob',
        'pnumber',
        'department',
        'current_level',
        'gender',
        'phone',
        'email',
        'nin',
        'sponsor_name',
        'sponsor_phone',
        'kin_name',
        'kin_phone',
        'session_admitted'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
