Route::get('/loginmahasiswa', function() {
    return view('auth.mahasiswa');
});

Route::get('/login/dosen-pa', function() {
    return view('auth.dosen-pa');
});

Route::get('/login/admin', function () {
    return view('auth.admin');
});

Route::get('/login/prodi', function () {
    return view('auth.prodi');
});