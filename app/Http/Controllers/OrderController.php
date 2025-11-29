<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use APP\Http\Requests\StoreOrderRequest;
USE APP\Http\Requests\UpdateOrderRequest;



class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    // $orders=order::orderbydesc('created_at')->paginate(10);
//    return view('orders.index',compact('orders'));
$fillters=$request()->only(['name','phone','status','min_amount','max_amount']);
if($request->filled('status')){
    $fillters['status']=explode(',',$request->input('status'));
}
$orders=Order::search($fillters)->orderbydesc('created_at')->paginate(10);
return view('orders.index',compact('orders','fillters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $order=order::create($request->validated());
        return redirect()->route('orders.index')->with('success','Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
        $order->load('orderItems');
        return view('orders.show',compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
        $order->update($request->validated());
        return redirect()->route('orders.index')->with('success','Order updated successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
        $order->update($request->validated());
        return redirect()->route('orders.index')->with('success','Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
        $order->delete();
        return redirect()->route('orders.index')->with('success','Order deleted successfully.');
    }
}
