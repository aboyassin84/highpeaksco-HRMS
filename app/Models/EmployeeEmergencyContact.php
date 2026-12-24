<?php
// app/Models/EmployeeEmergencyContact.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeEmergencyContact extends Model
{
    protected $fillable = [
        'employee_id',
        'egypt_address',
        'egypt_governorate',
        'egypt_city',
        'phone_1',
        'phone_1_relation',
        'phone_2',
        'phone_2_relation',
        'contact_person_name',
        'contact_person_relation',
        'contact_person_phone',
        'has_chronic_diseases',
        'chronic_diseases_details',
        'has_allergies',
        'allergies_details',
        'had_previous_surgery',
        'surgery_details',
        'blood_type',
        'takes_medications',
        'medications_details',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'has_chronic_diseases' => 'boolean',
        'has_allergies'        => 'boolean',
        'had_previous_surgery' => 'boolean',
        'takes_medications'    => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}