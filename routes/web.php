<?php 
 
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/jurusan/{jurusan}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{jurusan}', [JurusanController::class, 'update'])
    ->name('jurusan.update');

Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');

Route::get('/buku/create', [BukuController::class, 'create'])
    ->name('buku.create');

Route::post('/buku', [BukuController::class, 'store'])
    ->name('buku.store');

Route::get('/matakuliah', [MataKuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MataKuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MataKuliahController::class, 'show'])
    ->name('matakuliah.show');
    
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');
    
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');
    
Route::get('/jurusan/{id}', [JurusanController::class, 'show']);

Route::get('/', function () { 
    return view('welcome'); 
}); 
 
Route::get('/halo', function () { 
    return 'Halo, selamat datang di Laravel 13!'; 
}); 
 
// Arrow function (lebih ringkas) 
Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s')); 

// Parameter wajib 
Route::get('/profil/{nama}', function (string $nama) { 
    return "Halo, {$nama}!"; 
}); 
 
// Parameter opsional (beri nilai default) 
Route::get('/kategori/{nama?}', function (?string $nama = 'semua') { 
    return "Menampilkan kategori: {$nama}"; 
}); 
 
// Lebih dari satu parameter 
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) { 
    return "Kelas {$kode}, NIM {$nim}"; 
}); 

Route::get('/artikel/{id}', function (int $id) { 
    return "Artikel nomor {$id}"; 
})->whereNumber('id'); 
 
Route::get('/pengguna/{username}', function (string $username) { 
    return "Pengguna: {$username}"; 
})->whereAlpha('username'); 
 
Route::get('/kode/{kode}', function (string $kode) { 
    return "Kode: {$kode}"; 
})->where('kode', '[A-Z]{3}[0-9]{2}'); 

// Route::view tidak memerlukan closure 
Route::view('/tentang', 'tentang')->name('tentang'); 
 
Route::get('/kontak', function () { 
    return view('kontak', ['email' => 'info@kampus.ac.id']); 
})->name('kontak'); 

Route::prefix('admin')->name('admin.')->group(function () { 
 
    Route::get('/dashboard', fn () => 'Dashboard Admin') 
        ->name('dashboard');   // URL: /admin/dashboard, nama: admin.dashboard 
 
    Route::get('/pengaturan', fn () => 'Pengaturan Admin') 
        ->name('pengaturan');  // URL: /admin/pengaturan, nama: admin.pengaturan 
}); 

Route::redirect('/beranda', '/');

Route::resource('produk', ProdukController::class); // 7 route CRUD sekaligus

 Route::get('/profil', [
    MahasiswaController::class, 'profil'
])->name('mahasiswa.profil');

Route::get('/mahasiswa', [
    MahasiswaController::class, 'daftar'
])->name('mahasiswa.daftar');

Route::get('/mahasiswa/{nim}', [
    MahasiswaController::class, 'detail'
])->name('mahasiswa.detail'); 

// Dieksekusi bila tidak ada route yang cocok (letakkan paling bawah)
Route::fallback(function () {
    return response('Halaman tidak ditemukan (kustom).', 404);
});