<?php
//app\Models\Book.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'year_published',
        'category',
        'language',
        'description',
        'cover_url'
    ];

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    public function getTotalCopiesAttribute()
    {
        return $this->copies()->count();
    }

    public function getAvailableCopiesAttribute()
    {
        return $this->copies()->where('status', 'Available')->count();
    }

    public function getCoverUrlAttribute($value)
    {
        if (!$value) return null;
        if (str_starts_with($value, 'http')) return $value;
        if (str_starts_with($value, '/storage/')) return $value;
        return \Illuminate\Support\Facades\Storage::url($value);
    }
}
