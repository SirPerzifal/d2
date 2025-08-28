<?php

namespace App\Http\Controllers;

use App\Repositories\EodRepository;
use Illuminate\Http\Request;

class EodController extends Controller
{
    private $eod;

    public function __construct(EodRepository $eod)
    {
        $this->eod = $eod;
    }

    public function index()
    {
        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "Berhasil get data!",
            "data" => $this->eod->getAllDatas()
        ], 200);
    }
}
