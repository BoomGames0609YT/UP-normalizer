<?php

namespace App\Http\Controllers;

use App\Services\DadataService;
use App\Models\Request;
use App\Models\DailyStat;
use Illuminate\Http\Request as HttpRequest;

class NormalizeController extends Controller
{
    private DadataService $dadataService;

    public function __construct(DadataService $dadataService)
    {
        $this->dadataService = $dadataService;
    }

    public function index()
    {
        return view('normalize');
    }

    public function normalize(HttpRequest $request)
    {
        $request->validate([
            'type' => 'required|in:address,party,fio,email,phone',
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
}
