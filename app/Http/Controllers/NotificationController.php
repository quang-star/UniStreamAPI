<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Helpers\ResponseApi;
use App\Models\Push;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    private $responseApi;
    public function __construct(){
        $this->responseApi = new ResponseApi();
    }
   public function listNotification(Request $request)
    {
        $param = $request->all();
        $pushs = Push::select(
            'id', 'title', 'content', 'status', 'user_id', 'created_at'
        )->where('user_id', Auth::user()->id)
        ->orderBy('created_at', 'DESC')
        ->skip($param['offset'])->take($param['limit'])
        ->get()->map(function ($noti) {
            $noti->time_ago = Common::parseTimeAgo($noti->created_at);
            return $noti;
        }); 
        return $this->responseApi->success($pushs);
    }
}
