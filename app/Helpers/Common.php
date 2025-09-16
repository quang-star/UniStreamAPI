<?php
namespace App\Helpers;

use Carbon\Carbon;

class Common{
    /**
     * 
     * Global static method update info of live
     * @param  $live
     */
    public static function updateLiveInfo($live){
        // render thumbnail of live
        $live->thumbnail = env('APP_URL') . '/uploads/thumbnails/'. $live->thumbnail;
        $live->time_start = Common::parseTimeAgo($live->time_start);
        return $live;
    }

    /**
     * Global static method change to time ago
     *
     * @param [string] $time
     * @return string
     */
    public static function parseTimeAgo($time){
        return Carbon::parse($time)->diffForHumans();
    }
}