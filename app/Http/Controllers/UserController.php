<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Services\YoutubeLiveService;
use Illuminate\Http\Request;
use App\Helpers\ResponseApi;
use App\Models\Live;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    private $responseApi;
    // private $common;
    public function __construct()
    {
        $this->responseApi = new ResponseApi();
        // $this->common = new Common();
    }
    public function index(Request $request)
    {
        $param = $request->all();
        $responseData = [];
        $userId = Auth::id();
        // dd(config('const.live_limit'));
        $responseData['my_live'] = Live::join('users', 'lives.streamer_id', 'users.id')
            ->select(
                'lives.id',
                'users.name as streamer',
                'users.avatar',
                'lives.thumbnail',
                'lives.title',
                'lives.time_start'
            )->where('lives.streamer_id', $userId)
            ->orderBy('lives.time_start', 'desc')
            ->first();
        $responseData['my_live'] = Common::updateLiveInfo($responseData['my_live']);
        $responseData['list_live'] = Live::join('users', 'lives.streamer_id', 'users.id')
            ->select(
                'lives.id',
                'users.name as streamer',
                'users.avatar',
                'lives.thumbnail',
                'lives.title',
                'lives.time_start'
            )->where('lives.streamer_id', '<>', $userId)
            ->orderBy('lives.time_start', 'desc')
            ->limit(config('const.live_limit'))->get();
        foreach ($responseData['list_live'] as $live) {
            $live = Common::updateLiveInfo($live);
        }
        return $this->responseApi->success($responseData);
    }

    /**
     * 
     * Controller method render Google Auth URL
     *
     * @param \Illuminate\Http\Request $request
     * @return bool|string auth url
     */
    public function getGoogleLiveAuthURL(Request $request) {
        $youtubeLiveService = new YoutubeLiveService();
       // Response redirect url to client , client using this url access and get code
        return $this->responseApi->success(
            $youtubeLiveService->redirectAuthGoogle()
        );
    }
    /**
     * Controller method render Google Live token
     * 
     * 
     * @param \Illuminate\Http\Request $request
     * @return boot|string
     */

   public function renderToken(Request $request) 
    {
        $param = $request->all();
        $streamerId = Auth::id();
        // Render token data
        $youtubeLiveService = new YoutubeLiveService();
        $liveTokenData = $youtubeLiveService->renderToken($param['code'], $streamerId);
        // Save token to DB
        try {
            DB::table('users')->where('id', $streamerId)->update([
                'google_token' => $liveTokenData['google_live_token']
            ]);
            return $this->responseApi->success($streamerId);
        } catch (\Exception $e) {
            Log::error($e);
            return $this->responseApi->InternalServerError();
        }
    }

    public function googleRegisterLive(Request $request){
        $param = $request->all();
        $fileName = '';
        if($request->hasFile('thumbnail')){
            $file = $request->file('thumbnail');
            $fileName = md5(date('Y-m-d h:i:s')) . $file->getClientOriginalExtension();
            // Save to public folder
            $file->move(public_path('uploads/thumbnails/'), $fileName);
        }
        // Query Google live token
        $googleLiveToken = User::select('google_token')->where('id', Auth::id())->first();
        if(is_null($googleLiveToken->google_token)){
            return $this->responseApi->UnAuthorization();
        }
        // Create new Live session
        $youtubeLiveService = new YoutubeLiveService();
        $liveSession = $youtubeLiveService->createLiveStream(
            $param['title'],
            $googleLiveToken->google_token
        );
        if($liveSession == 'Token expired'){
            return $this->responseApi->UnAuthorization();
        }
        //Save to DB
        $live = new Live();
        $live->streamer_id = Auth::id();
        $live->title = $param['title'];
        $live->thumbnail = $fileName;
        $live->time_start = $param['start_time'];
        $live->time_end = Carbon::create($param['start_time'])->addHours(2);
        $live->stream_url = $liveSession['stream_url'];
        $live->stream_key = $liveSession['stream_key'];
        $live->watch_url = $liveSession['watch_url'];
        $live->embed_url = $liveSession['embed_url'];
        $live->save();
        return $this->responseApi->success($live);
    }
}
