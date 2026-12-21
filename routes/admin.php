<?php
	
	use Illuminate\Http\Request;
	use Illuminate\Support\Facades\Route;

	use App\Http\Controllers\Admin\AuthController;

	Route::get('/', [AuthController::class, 'index'])->name('webadmin.index');
	Route::post('/login', [AuthController::class, 'login'])->name('webadmin.login');


?>