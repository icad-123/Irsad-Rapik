<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'borrowed_date',
        'due_date',
        'returned_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrowed_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Student::class, 'member_id');
    }
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'member_id');
    }

    public function isOverdue()
    {
        return $this->status === 'borrowed' && now()->greaterThan($this->due_date);
    }

    public function isReturned()
    {
        return $this->status === 'returned';
    }
}
