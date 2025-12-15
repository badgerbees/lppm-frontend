<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Auth Routes
Route::view('/', 'auth.login')->name('login');
Route::view('/forgot-password', 'auth.forgot-password')->name('forgot-password');

// Dashboard & Main Routes
Route::view('/dashboard', 'dashboard.index')->name('dashboard');

// Hibah Routes
Route::view('/hibah', 'hibah.index')->name('hibah.index');
Route::view('/hibah/create', 'hibah.create')->name('hibah.create');
Route::view('/hibah/{id}', 'hibah.show')->name('hibah.show');

// Penelitian Routes
Route::view('/penelitian', 'penelitian.index')->name('penelitian.index');

// Pengabdian Routes
Route::view('/pengabdian', 'pengabdian.index')->name('pengabdian.index');

// Publikasi Routes
Route::view('/publikasi/artikel', 'publikasi.artikel')->name('publikasi.artikel');
Route::view('/publikasi/buku', 'publikasi.buku')->name('publikasi.buku');
Route::view('/publikasi/hki', 'publikasi.hki')->name('publikasi.hki');
Route::view('/publikasi/prototype', 'publikasi.prototype')->name('publikasi.prototype');

// Surat Tugas Routes
Route::view('/surat-tugas', 'surat-tugas.index')->name('surat-tugas.index');

// Konferensi Routes
Route::view('/konferensi', 'konferensi.index')->name('konferensi.index');

// Profil Routes
Route::view('/profil', 'profil.index')->name('profil.index');
