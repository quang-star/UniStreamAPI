<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoAPIController extends Controller
{
    public function list()
    {
        $data = DB::table('demo')->select('qty')->pluck('qty')->toArray();

        return response()->json([
            'code' => 200,
            'data' => $data,
            'message' => 'success']);
    }
}
