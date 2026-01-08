<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Models\Cake;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('auth.select-login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login/admin', [AuthController::class, 'showLogin']);
Route::get('/login/user', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| HALAMAN USER (HOME)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    if (auth()->user()->role === 'admin') {
        return redirect('/admin/orders');
    }

    $cakes = Cake::all();
    return view('home.index', compact('cakes'));
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| ORDER USER
|--------------------------------------------------------------------------
*/
Route::get('/order/{id}', function ($id) {
    $cake = Cake::findOrFail($id);
    return view('order.create', compact('cake'));
})->middleware('auth');

Route::post('/order', function () {

    $cake = Cake::findOrFail(request('cake_id'));

    if (request('quantity') > $cake->stock) {
        return back()->with('error', 'Stok tidak mencukupi');
    }

    $order = Order::create([
        'user_id'       => auth()->id(),
        'cake_id'       => $cake->id,
        'customer_name' => request('customer_name'),
        'quantity'      => request('quantity'),
        'total_price'   => $cake->price * request('quantity'),
        'address'       => request('address'),
        'phone'         => request('phone'),
    ]);

    $cake->decrement('stock', request('quantity'));

    return redirect('/order/success/' . $order->id);

})->middleware('auth');

Route::get('/order/success/{id}', function ($id) {
    $order = Order::with('cake')->findOrFail($id);
    return view('order.success', compact('order'));
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - ORDERS
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/orders', function () {
        $orders = Order::with('cake')->latest()->get();
        return view('admin.orders', compact('orders'));
    });

    Route::put('/admin/order/{id}/proses', function ($id) {
        Order::where('id', $id)->update(['status' => 'diproses']);
        return back();
    })->name('admin.order.proses');

    Route::put('/admin/order/{id}/terima', function ($id) {
        Order::where('id', $id)->update(['status' => 'diterima']);
        return back();
    })->name('admin.order.terima');

    Route::put('/admin/order/{id}/batal', function ($id) {
        Order::where('id', $id)->update(['status' => 'dibatalkan']);
        return back();
    })->name('admin.order.batal');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - KELOLA KUE
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/cakes', function () {
        $cakes = Cake::all();
        return view('admin.cakes', compact('cakes'));
    });

    // TAMBAH KUE
    Route::post('/admin/cakes', function () {

        $imageName = null;

        if (request()->hasFile('image')) {
            $imageName = request()->file('image')->getClientOriginalName();
            request()->file('image')->move(
                public_path('images/cakes'),
                $imageName
            );
        }

        Cake::create([
            'name'  => request('name'),
            'price' => request('price'),
            'stock' => request('stock'),
            'image' => $imageName,
        ]);

        return back()->with('success', 'Kue berhasil ditambahkan');
    });
/*
|--------------------------------------------------------------------------
| ADMIN - EDIT & DELETE CAKES
|--------------------------------------------------------------------------
*/

Route::get('/admin/cakes/{id}/edit', function ($id) {
    $cake = \App\Models\Cake::findOrFail($id);
    return view('admin.cakes_edit', compact('cake'));
})->middleware(['auth','admin']);

Route::put('/admin/cakes/{id}', function ($id) {

    $cake = \App\Models\Cake::findOrFail($id);

    // upload gambar jika ada
    if (request()->hasFile('image')) {
        $imageName = request()->file('image')->getClientOriginalName();
        request()->file('image')->move(public_path('images/cakes'), $imageName);
        $cake->image = $imageName;
    }

    $cake->update([
        'name'  => request('name'),
        'price' => request('price'),
        'stock' => request('stock'),
    ]);

    return redirect('/admin/cakes')->with('success','Produk berhasil diperbarui');

})->middleware(['auth','admin']);

Route::delete('/admin/cakes/{id}', function ($id) {
    \App\Models\Cake::findOrFail($id)->delete();
    return back()->with('success','Produk berhasil dihapus');
})->middleware(['auth','admin']);


// HAPUS PRODUK (DELETE ASLI)
Route::delete('/admin/cakes/{id}', function ($id) {
    \App\Models\Cake::findOrFail($id)->delete();
    return back()->with('success', 'Produk berhasil dihapus');
})->middleware(['auth', 'admin']);

    /*
    |--------------------------------------------------------------------------
    | ADMIN - DATA PELANGGAN
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/pelanggan', function () {

        $pelanggan = Order::select(
            'customer_name',
            'phone',
            'address',
            \DB::raw('COUNT(*) as total_pesanan'),
            \DB::raw('SUM(total_price) as total_belanja'),
            \DB::raw('MAX(created_at) as last_order')
        )
        ->groupBy('customer_name', 'phone', 'address')
        ->orderByDesc('last_order') // 🔥 URUT BERDASARKAN TANGGAL TERBARU
        ->get();

        return view('admin.pelanggan', compact('pelanggan'));
    });

    Route::get('/admin/pelanggan/{customer_name}/{phone}', function ($customer_name, $phone) {

        $orders = Order::with('cake')
            ->where('customer_name', urldecode($customer_name))
            ->where('phone', $phone)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pelanggan_detail', [
            'orders'        => $orders,
            'customer_name' => urldecode($customer_name),
            'phone'         => $phone
        ]);
    });

});

/*
|--------------------------------------------------------------------------
| ADMIN - HAPUS DATA PELANGGAN
|--------------------------------------------------------------------------
*/
Route::delete('/admin/pelanggan/hapus/{customer_name}/{phone}', function ($customer_name, $phone) {

    \App\Models\Order::where('customer_name', urldecode($customer_name))
        ->where('phone', $phone)
        ->delete();

    return redirect('/admin/pelanggan')
        ->with('success', 'Data pelanggan berhasil dihapus');

})->middleware(['auth', 'admin']);


Route::delete('/admin/pelanggan/hapus-semua', function () {

    \App\Models\Order::truncate();

    return redirect('/admin/pelanggan')
        ->with('success', 'Semua data pelanggan berhasil dihapus');

})->middleware(['auth', 'admin']);

