<?php

use App\Http\Controllers\CitizenReportController;
use App\Http\Controllers\GovernmentPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GovernmentPortalController::class, 'index'])->name('portal.home');
Route::get('/layanan/{service:slug}', [GovernmentPortalController::class, 'showService'])->name('portal.service.show');
Route::get('/berita/{article:slug}', [GovernmentPortalController::class, 'showArticle'])->name('portal.article.show');
Route::post('/pengaduan', [CitizenReportController::class, 'store'])->name('reports.store');
Route::get('/pengaduan/lacak', [CitizenReportController::class, 'track'])->name('reports.track');
