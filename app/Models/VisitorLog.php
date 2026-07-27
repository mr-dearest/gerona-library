<?php
//app\Models\VisitorLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    protected $fillable = [
        'patron_id',
        'visitor_name',
        'address',
        'school',
        'contact_number',
        'purpose',
        'time_in',
        'time_out',
        'signature',
    ];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function patron()

    {
        return $this->belongsTo(Patron::class);
    }
}

