<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'tbluser';
    protected $primaryKey = 'userid';
    
    protected $fillable = [
        'username', 
        'password', 
        'gender'
    ];
    
    // HIDE these fields from JSON responses
    protected $hidden = [
        'password',
        'created_at',
        'updated_at'
    ];
}