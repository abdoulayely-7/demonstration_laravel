<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class CompteController extends Controller
{
    public function index():JsonResponse{
        return response()->json(
            [
                'success'=>true,
                'data'=>Compte::all()
            ],
            
        );
    }


       public function show():JsonResponse{
        return response()->json(
            [
                'success'=>true,
                'data'=>[]
            ],
            
        );
    }
}
