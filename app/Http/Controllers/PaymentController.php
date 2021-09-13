<?php

namespace App\Http\Controllers;

use App\Cart;
use App\JobUserRel;
use App\Order;
use App\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        return view('frontend.payment_confirmation');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $user_id = Auth::user()->id;


        $cartSum = DB::table('jobs')
            ->join('carts', 'carts.job_id', '=', 'jobs.id')

            ->where('carts.user_id', $user_id)
            ->whereNull('carts.order_id')
            ->sum('carts.apply_price');
        $vat = 20;
        $vat_percentage_value = 0;
        $total = 0;

        if ($cartSum > 0) {
            $vat_percentage_value = ($cartSum * $vat) / 100;
            $total = $cartSum + $vat_percentage_value;
        }



        $order = Order::create([
            'user_id' => $user_id,
            'total_price' => $total,
            'submit_date' => date('Y-m-d H:i:s'),
            'status' => 'success'

        ]);

        Cart::where('user_id', $user_id)->whereNull('order_id')->update(['order_id' => $order->id]);

        $cart_list = Cart::where(['user_id' => $user_id, 'order_id' => $order->id])->get();
        foreach ($cart_list as $key => $cart) {
            JobUserRel::create(['user_id' => $cart->user_id, 'job_id' => $cart->job_id]);
        }

        Payment::create([
            'user_id' => $user_id,
            'order_id' => $order->id,
            'transaction_id' => 0,
            'amount' => $total,
            'submit_date' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->route('paymentConfirmation');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Payment $payment)
    {
        //
    }
}
