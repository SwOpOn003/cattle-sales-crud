<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CattleListingController;

// Cattle Sales Listings CRUD
Route::resource('cattle-listings', CattleListingController::class);
