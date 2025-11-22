<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationUpdate extends Model
{
    protected $table = 'notifications_updates';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'update_id',
    ];
}
