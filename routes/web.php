<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.welcome_admin');
});

Route::get('/user.welcome_user', function () {
    return view('user.welcome_user');
})->name('user.welcome_user');

Route::get('/admin.agenda', function () {
    return view('admin.agenda');
})->name('admin.agenda');

Route::get('/admin.buku_tamu', function () {
    return view('admin.buku_tamu');
})->name('admin.buku_tamu');

Route::get('/admin.kelola_tata_surat', function () {
    return view('admin.kelola_tata_surat');
})->name('admin.kelola_tata_surat');

Route::get('/admin.kelola_dokumen_arsip', function () {
    return view('admin.kelola_dokumen_arsip');
})->name('admin.kelola_dokumen_arsip');

Route::get('/admin.undangan_dikirim', function () {
    return view('admin.undangan_dikirim');
})->name('admin.undangan_dikirim');

Route::get('/admin.surat_balasan', function () {
    return view('admin.surat_balasan');
})->name('admin.surat_balasan');

Route::get('/user.pop_up_agenda', function () {
    return view('user.pop_up_agenda');
})->name('user.pop_up_agenda');

Route::get('/user.pop_up_buku_tamu', function () {
    return view('user.pop_up_buku_tamu');
})->name('user.pop_up_buku_tamu');

Route::get('/admin.tambah_buku_tamu_1', function () {
    return view('admin.tambah_buku_tamu_1');
})->name('admin.tambah_buku_tamu_1');

Route::get('/user.tambah_buku_tamu_2', function () {
    return view('user.tambah_buku_tamu_2');
})->name('user.tambah_buku_tamu_2');

Route::get('/admin.tambah_jadwal_agenda_1', function () {
    return view('admin.tambah_jadwal_agenda_1');
})->name('admintambah_jadwal_agenda_1');

Route::get('/admin.tambah_jadwal_agenda_2', function () {
    return view('admin.tambah_jadwal_agenda_2');
})->name('admin.tambah_jadwal_agenda_2');

Route::get('/admin.tambah_jadwal_agenda_3', function () {
    return view('admin.tambah_jadwal_agenda_3');
})->name('admin.tambah_jadwal_agenda_3');

Route::get('/user.tambah_jadwal_agenda_4', function () {
    return view('user.tambah_jadwal_agenda_4');
})->name('user.tambah_jadwal_agenda_4');

Route::get('/admin.tambah_undangan_baru_1', function () {
    return view('admin.tambah_undangan_baru_1');
})->name('admin.tambah_undangan_baru_1');

Route::get('/admin.tambah_undangan_baru_2', function () {
    return view('admin.tambah_undangan_baru_2');
})->name('admin.tambah_undangan_baru_2');

Route::get('/admin.profile', function () {
    return view('admin.profile');
})->name('admin.profile');

Route::get('/admin.notifikasi', function () {
    return view('admin.notifikasi');
})->name('admin.notifikasi');

Route::get('/admin.login', function () {
    return view('admin.login');
})->name('admin.login');