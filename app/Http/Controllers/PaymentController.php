<?php
namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Repositories\PaymentRepository;
use App\Services\PaymentService;
use App\Services\ApiResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentService $service;
    protected PaymentRepository $repo;

    public function __construct(PaymentService $service, PaymentRepository $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    // GET /api/orders/{order}/payments
    public function index(Order $order)
    {
        // authorize order belongs to user (example)
        if ($order->user_id !== Auth::id()) abort(403);

        $payments = $this->repo->listForOrder($order, request()->query('per_page', 10));
        return PaymentResource::collection($payments);
    }

    // POST /api/orders/{order}/payments
    public function store(PaymentRequest $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return ApiResponse::error('Forbidden', [], 403);
        }

        $payload = $request->validated();

        try {
            $payment = $this->service->process($order, $payload);
            return new PaymentResource($payment);
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), [], 400);
        } catch (\Throwable $e) {
            // let global handler catch if you want unified error — but give meaningful fallback
            return ApiResponse::error('Payment processing failed', ['exception' => $e->getMessage()], 500);
        }
    }

    // optional: GET /api/payments (admin)
    public function all(Request $request)
    {
        // protect this route with admin middleware in real app
        $payments = $this->repo->all($request->query('per_page', 20));
        return PaymentResource::collection($payments);
    }
}
