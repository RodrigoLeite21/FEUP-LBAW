<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationContribution extends Model
{
    protected $table = 'notifications_contributions';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'notification_id',
        'contribution_id',
    ];
}
