<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'member_number',
        'birth_date',
        'status',
        'membership_date',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}
