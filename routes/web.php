<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfilCvController;
use App\Http\Controllers\BankCvController;
use App\Http\Controllers\DataCustomerController;
use App\Http\Controllers\ProdukCustomerController;
use App\Http\Controllers\DataSupplierController;
use App\Http\Controllers\ProdukSupplierController;
use App\Http\Controllers\SkkController;
use App\Http\Controllers\SkkItemController;
use App\Http\Controllers\PiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Tambahkan route untuk setiap halaman dashboard
Route::get('/profilcv', [App\Http\Controllers\ProfilCvController::class, 'index'])->name('profilcv.index');
Route::get('/bankcv', [App\Http\Controllers\BankCvController::class, 'index'])->name('bankcv.index');
Route::get('/datacustomer', [App\Http\Controllers\DataCustomerController::class, 'index'])->name('datacustomer.index');
Route::get('/produkcustomer', [App\Http\Controllers\ProdukCustomerController::class, 'index'])->name('produkcustomer.index');
Route::get('/datasupplier', [App\Http\Controllers\DataSupplierController::class, 'index'])->name('datasupplier.index');
Route::get('/produksupplier', [App\Http\Controllers\ProdukSupplierController::class, 'index'])->name('produksupplier.index');



Route::resource('profilcv', ProfilCvController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'  => 'profilcv.index',
        'store'  => 'profilcv.store',
        'update' => 'profilcv.update',
        'destroy'=> 'profilcv.destroy',
    ])
    ->middleware('auth');


Route::resource('bankcv', BankCvController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'  => 'bankcv.index',
        'store'  => 'bankcv.store',
        'update' => 'bankcv.update',
        'destroy'=> 'bankcv.destroy',
    ])
    ->middleware('auth');

Route::resource('customer', DataCustomerController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'  => 'customer.index',
        'store'  => 'customer.store',
        'update' => 'customer.update',
        'destroy'=> 'customer.destroy',
    ])
    ->middleware('auth');
    

Route::resource('product', ProdukCustomerController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'  => 'product.index',
        'store'  => 'product.store',
        'update' => 'product.update',
        'destroy'=> 'product.destroy',
    ])->middleware('auth');

Route::resource('supplier', DataSupplierController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'   => 'supplier.index',
        'store'   => 'supplier.store',
        'update'  => 'supplier.update',
        'destroy' => 'supplier.destroy',
    ])->middleware('auth');


Route::resource('produk-supplier', ProdukSupplierController::class)
    ->only(['index','store','update','destroy'])
    ->names([
        'index'   => 'produk-supplier.index',
        'store'   => 'produk-supplier.store',
        'update'  => 'produk-supplier.update',
        'destroy' => 'produk-supplier.destroy',
    ])
    // pastikan placeholder -> parameter binding = produk_supplier
    ->parameters(['produk-supplier' => 'produk_supplier'])
    ->middleware('auth');




Route::middleware('auth')->group(function () {
    Route::resource('pi', PiController::class)
        ->only(['index','store','show','update','destroy'])
        ->names([
            'index'   => 'pi.index',
            'store'   => 'pi.store',
            'show'    => 'pi.show',
            'update'  => 'pi.update',
            'destroy' => 'pi.destroy',
        ]);

    Route::get('/pi/{pi}/produk', [PiController::class, 'products'])->name('pi.products');

    Route::get('/pi/{pi}/print', [PiController::class, 'print'])->name('pi.print');
});

use App\Http\Controllers\PiItemController;

Route::middleware('auth')->group(function () {
    Route::get('/pi/{pi}/produk', [PiItemController::class, 'index'])->name('pi.products');
    Route::post('/pi/{pi}/produk', [PiItemController::class, 'store'])->name('pi.products.store');
    Route::put('/pi/{pi}/produk/{item}', [PiItemController::class, 'update'])->name('pi.products.update');
    Route::delete('/pi/{pi}/produk/{item}', [PiItemController::class, 'destroy'])->name('pi.products.destroy');
});



Route::middleware('auth')->group(function () {

    Route::get('/skk', [SkkController::class, 'index'])->name('skk.index');

    Route::get('/skk/{skk}/print', [SkkController::class, 'print'])->name('skk.print');

    Route::post('/skk', [SkkController::class, 'store'])->name('skk.store');
    Route::put('/skk/{skk}', [SkkController::class, 'update'])->name('skk.update');
    Route::delete('/skk/{skk}', [SkkController::class, 'destroy'])->name('skk.destroy');

    // Items
    Route::get('skk/{skk}/items',                 [SkkItemController::class,'index'])->name('skk.items.index');
    Route::post('skk/{skk}/items',                [SkkItemController::class,'store'])->name('skk.items.store');

    // === Rute UPDATE utama (disarankan): butuh {item} ===
    Route::put('skk/{skk}/items/{item}',          [SkkItemController::class,'update'])->name('skk.items.update');

    // === Rute UPDATE fallback (mengatasi 405 kalau action tidak menyertakan {item}) ===
    Route::put('skk/{skk}/items',                 [SkkItemController::class,'updateByProduct'])->name('skk.items.updateByProduct');

    Route::delete('skk/{skk}/items/{item}',       [SkkItemController::class,'destroy'])->name('skk.items.destroy');
});