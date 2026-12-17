<?php

namespace App\Http\Controllers;

use App\Services\DadataService;
use App\Models\Request;
use App\Models\DailyStat;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class NormalizeController extends Controller
{
    private DadataService $dadataService;

    public function __construct(DadataService $dadataService)
    {
        $this->dadataService = $dadataService;
    }

    public function home()
    {
        return view('home');
    }

    public function form()
    {
        return view('normalize');
    }

    public function normalize(HttpRequest $request)
    {
        $request->validate([
            'type' => 'required|in:address,party,fio,email,bank',
            'query' => 'required|string|max:500',
        ]);

        $result = $this->dadataService->normalize(
            $request->input('type'),
            $request->input('query')
        );

        Request::create([
            'request_type' => $request->input('type'),
            'raw_input' => $request->input('query'),
            'status' => isset($result['result']['error']) ? 'error' : 'success',
        ]);

        return response()->json($result);
    }

    public function stats()
    {
        $today = DailyStat::where('stat_date', now()->toDateString())->first();
        return view('stats', compact('today'));
    }

    public function health()
    {
        $db = true;
        $redis = true;
        $key = (bool) config('services.dadata.api_key');

        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $db = false;
        }

        try {
            Redis::ping();
        } catch (\Exception $e) {
            $redis = false;
        }

        $ok = $db && $redis && $key;

        return response()->json([
            'status' => $ok ? 'ok' : 'degraded',
            'database' => $db,
            'redis' => $redis,
            'dadata_key' => $key,
            'time' => now()->toDateTimeString(),
        ], $ok ? 200 : 503);
    }

    public function history()
    {
        $requests = Request::orderBy('created_at', 'desc')->take(50)->get();
        return view('history', compact('requests'));
    }
}