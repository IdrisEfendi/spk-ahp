<?php

namespace App\Http\Controllers;

use App\Services\AhpService;

class RankingController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function show(int $id)
    {
        $data = $this->ahpService->getFullPerhitungan($id);
        return view('ranking.show', $data);
    }
}
