<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    protected $fillable = [
        'user_id',
        'type_motion',
        'object',
        'description',
        'datetime'
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }

    public static function log( $type_motion, $object, $description = null)
    {
        return self::create([
            'user_id' => auth()->id(),
            'type_motion' => $type_motion,
            'object' => $object,
            'description' => $description,
            'datetime' => now(),
        ]);
    }
    public static function logCreate($object, $description = null)
    {
        return self::log('create', $object, $description);
    }

    public static function logUpdate($object, $description = null)
    {
        return self::log('update', $object, $description);
    }

    public static function logDelete($object, $description = null)
    {
        return self::log('delete', $object, $description);
    }
}
