<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kid extends Model
{
    protected $fillable = ['name', 'age', 'parent_id', 'avatar'];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }
}