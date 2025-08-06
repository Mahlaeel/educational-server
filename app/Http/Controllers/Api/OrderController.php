<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        
        return response()
        ->json([
            'orders' => $orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required',
            'tenant_id' => 'required',
            'student_id' => 'required',
            'session_id' => 'required'
        ]);

        $order = Order::create($data);

        return response()
        ->json([
            'message' => 'تم ارسال طلب التسجيل بنجاح سيتم اعلامك بالنتيجة'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::findOrFail($id);

        return response()
        ->json([
            'order' => $order
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $data = $request->validate([
            'status' => 'required | in:قيد المراجعة, مقبول, مرفوض'
        ]);

        $order->update($data);

        return response()
        ->json([
            'message' => 'تم تعديل الحالة بنجاح',
            'order' => $order
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return response()
        ->json([
            'message' => 'تم حذف الطلب بنجاح',
        ]);
    }
}
