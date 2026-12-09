<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteAnalytics extends Model
{
    protected $table = 'website_analytics';

    protected $fillable = [
        'event_type',
        'visitor_id',
        'page_path',
        'page_url',
        'referrer',
        'element',
        'device_type',
    ];
}
