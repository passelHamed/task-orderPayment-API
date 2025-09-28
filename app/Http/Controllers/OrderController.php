<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Repositories\OrderRepository;
use App\Services\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $repo;

    public function __construct(OrderRepository $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        return ApiResponse::success(
            $this->repo->all($request->only('status')),
            'Orders fetched successfully'
        );
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->repo->store($request->validated(), Auth::id());
        return ApiResponse::success($order, 'Order created successfully', 201);
    }

    public function show(Order $order)
    {
        return ApiResponse::success($order->load('products'), 'Order fetched successfully');
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $order = $this->repo->update($order, $request->validated());
        return ApiResponse::success($order, 'Order updated successfully');
    }

    public function destroy(Order $order)
    {
        try {
            $this->repo->delete($order);
            return ApiResponse::success([], 'Order deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), 400);
        }
    }
}
