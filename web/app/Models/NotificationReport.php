<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationReport extends Model
{
    protected $table = 'notifications_reports';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'report_id',
    ];
}
