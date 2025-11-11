<?php

use App\Http\Controllers\Admin\dashboardcontroller;
use App\Http\Controllers\Admin\kategoricontroller;
use App\Http\Controllers\Admin\membership_plancontroller;
use App\Http\Controllers\Admin\membershipcontroller;
use App\Http\Controllers\Admin\pertandingancontroller;
use App\Http\Controllers\Admin\tiket_ordercontroller;
use App\Http\Controllers\Admin\tiket_tersediacontroller;
use App\Http\Controllers\Admin\tiketcontroller;
use App\Http\Controllers\Admin\usercontroller;
use App\Http\Controllers\Admin\membership_ordercontroller;
use App\Http\Controllers\customer\belitiketcontroller;
use App\Http\Controllers\customer\membershipupgradecontroller;
use App\Http\Controllers\customer\userdashboardcontroller;
use App\Http\Controllers\customer\jadwalcontroller;
use App\Http\Controllers\customer\yourtiketcontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;


Route::get('/', function () {
    return view('login');
});


Route::get('/login', [usercontroller::class, 'login'])->name('login');
Route::post('/actionlogin', [usercontroller::class, 'actionlogin'])->name('actionlogin');
Route::get('/register', [AdminUserController::class, 'register'])->name('register');
Route::post('/actionregister', [AdminUserController::class, 'actionregister'])->name('actionregister');

Route::middleware(['auth'])->group(function () {
    Route::post('/actionlogout', [usercontroller::class, 'logout'])->name('logout');
});

route::middleware(['auth','usertype:admin'])->group(function () {
        route::get('/dashboard', [dashboardcontroller::class, 'index'])->name('admin.dashboard');
        route::get('/datakategori', [kategoricontroller::class, 'index'])->name('datakategori.index');
        route::get('/datakategori/create', [kategoricontroller::class, 'create'])->name('datakategori.create');
        route::post('/datakategori/simpan', [kategoricontroller::class, 'store'])->name('datakategori.store');
        route::get('/datakategori/{id}/edit', [kategoricontroller::class, 'edit'])->name('datakategori.edit');
        route::put('/datakategori/{id}/update', [kategoricontroller::class, 'update'])->name('datakategori.update');
        route::delete('/datakategori/{id}/delete', [kategoricontroller::class, 'destroy'])->name('datakategori.destroy');

        route::get('/membershiporder', [membership_ordercontroller::class, 'index'])->name('datamembershiporder.index');
        route::get('/membershiporder/create', [membership_ordercontroller::class, 'create'])->name('datamembershiporder.create');
        route::post('/membershiporder/simpan', [membership_ordercontroller::class, 'store'])->name('datamembershiporder.store');
    route::put('/membershiporder/{id}/update', [membership_ordercontroller::class, 'update'])->name('datamembershiporder.update');

        route::get('/membershipplan', [membership_plancontroller::class, 'index'])->name('datamembershipplan.index');
        route::get('/membershipplan/create', [membership_plancontroller::class, 'create'])->name('datamembershipplan.create');
        route::post('/membershipplan/simpan', [membership_plancontroller::class, 'store'])->name('datamembershipplan.store');
        route::get('/membershipplan/{id}/edit', [membership_plancontroller::class, 'edit'])->name('datamembershipplan.edit');
        route::put('/membershipplan/{id}/update', [membership_plancontroller::class, 'update'])->name('datamembershiplan.update');
        route::delete('/membershipplan/{id}/delete', [membership_plancontroller::class, 'destroy'])->name('datamembershipplan.destroy');

        route::get('/user', [usercontroller::class, 'indexadmin'])->name('user.index');
        route::get( '/user/create', [usercontroller::class, 'create'])->name('user.create');
        route::post('/user/simpan', [usercontroller::class, 'store'])->name('user.store');
        route::delete('/user/{id}/delete', [usercontroller::class, 'destroy'])->name('user.destroy');

        route::get('/pertandingan', [pertandingancontroller::class, 'index'])->name('pertandingan.index');
        route::get('/pertandingan/create', [pertandingancontroller::class, 'create'])->name('pertandingan.create');
        route::post('/pertandingan', [pertandingancontroller::class, 'store'])->name('pertandingan.store');
        route::get('/pertandingan/{id}/edit', [pertandingancontroller::class, 'edit'])->name('pertandingan.edit');
        route::put('/pertandingan/{id}/update', [pertandingancontroller::class, 'update'])->name('pertandingan.update');
        route::delete('/pertandingan/{id}/delete', [pertandingancontroller::class, 'destroy'])->name('pertandingan.destroy');

        route::get('/membership', [membershipcontroller::class, 'index'])->name('membership.index');
        route::get('membership/create', [membershipcontroller::class, 'create'])->name('membership.create');
        route::post('/membership', [membershipcontroller::class, 'store'])->name('membership.store');

        route::get('/tikettersedia', [tiket_tersediacontroller::class, 'index'])->name('tikettersedia.index');
        route::get('/tikettersedia/create', [tiket_tersediacontroller::class, 'create'])->name('tikettersedia.create');
        route::post('/tikettersedia', [tiket_tersediacontroller::class, 'store'])->name('tikettersedia.store');
        route::get('/tikettersedia/{id}/edit', [tiket_tersediacontroller::class, 'edit'])->name('tikettersedia.edit');
        route::put('/tikettersedia/{id}/update', [tiket_tersediacontroller::class, 'update'])->name('tikettersedia.update');
        route::delete('/tikettersedia/{id}/delete', [tiket_tersediacontroller::class, 'destroy'])->name('tikettersedia.destroy');

        route::get('/tiket', [tiketcontroller::class, 'index'])->name('admin.tiket.index');
        route::get('/tiketorder', [tiket_ordercontroller::class, 'index'])->name('tiketorder.index');
        route::put('/tiketorder/{id}/update', [tiket_ordercontroller::class, 'update'])->name('admin.tiket_order.update');
});


route::middleware(['auth','usertype:customer'])->group(function () {

    route::get('/userdashboard', [userdashboardcontroller::class, 'index'])->name('userdashboard');
    route::get('/profil', [userdashboardcontroller::class, 'profil'])->name('user.profil');
    route::put('/updateprofil', [userdashboardcontroller::class, 'updateprofil'])->name('user.updateprofil');
    route::get('/changepassword', [userdashboardcontroller::class, 'changepassword'])->name('user.changepassword');
    route::put('/updatepassword', [userdashboardcontroller::class, 'updatepassword'])->name('user.passwordupdate');
    route::get('/membershipupgrade', [membershipupgradecontroller::class, 'index'])->name('membership.index');
    route::get('/membershipcheckout/{id}/checkout', [membershipupgradecontroller::class, 'checkout'])->name('membership.checkout');
    route::post('/membershiporder/store', [membershipupgradecontroller::class, 'storeOrder'])->name('membershiporder.store');
    route::get('/belitiket', [belitiketcontroller::class, 'index'])->name('customer.belitiket.index');
    route::get('/belitiket/{id}', [belitiketcontroller::class, 'show'])->name('belitiket.create');
    route::post('/belitiket/store', [belitiketcontroller::class, 'store'])->name('customer.tiket.store');
    route::get('/yourtiket', [yourtiketcontroller::class, 'index'])->name('customer.yourtiket.index');
    route::get('/yourtiket/{id}', [yourtiketcontroller::class, 'show'])->name('customer.yourtiket.show');
});

route::middleware(['auth','usertype:scanner'])->group(function () {

    route::get('/tiket/scan', [tiketcontroller::class, 'scan'])->name('tiket.scan');
    route::post('/tiket/scan/verify', [tiketcontroller::class, 'verifyScan'])->name('tiket.scan.verify');
});
