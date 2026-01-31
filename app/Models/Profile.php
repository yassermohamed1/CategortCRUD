<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;
    protected $primaryKey = 'user_id';
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'city',
        'birthday',
        'bostal_code',
        'gender',
        'state',
        'local',
        'street_address',
        'country',
    ];
    public function user()
    {
        $this->belongsTo(User::class, 'user_id', 'id');
    }
}
