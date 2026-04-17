<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\OrderService;
use App\Services\OrderService;
use App\Http\Resources\LicenseResource;

class OrderController extends Controller
{
    public function store(OrderRequest $request) {
    $license = app(OrderService::class)
        ->createOrder($request->user_id, $request->product_id);

    return new LicenseResource($license)
    }
}
