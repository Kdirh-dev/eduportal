<?php
// app/Models/SchoolLevel.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'is_active'
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
