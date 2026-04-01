<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // danh sách lịch
    public function index()
    {
        $appointments = Appointment::with('customer')
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    // form tạo
    public function create()
    {
        $customers = Customer::all();
        return view('appointments.create', compact('customers'));
    }

    // lưu lịch
public function store(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'time' => 'required'
    ]);

    // xử lý khách
    if ($request->customer_name) {
        $customer = Customer::firstOrCreate([
            'name' => $request->customer_name
        ]);
    } else {
        return back()->with('error', 'Phải nhập tên khách!');
    }

    // check quá khứ
    $datetime = Carbon::parse($request->date . ' ' . $request->time);

    if ($datetime->isPast()) {
        return back()->with('error', 'Không được đặt lịch trong quá khứ!');
    }

    // check trùng lịch
    $exists = Appointment::where('date', $request->date)
        ->where('time', $request->time)
        ->exists();

    if ($exists) {
        return back()->with('error', 'Khung giờ này đã có người đặt!');
    }

    // lưu
    Appointment::create([
        'customer_id' => $customer->id,
        'date' => $request->date,
        'time' => $request->time
    ]);

    return redirect()->route('appointments.index')
        ->with('success', 'Đặt lịch thành công!');
}
    // hủy lịch
    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Đã hủy lịch!');
    }
}