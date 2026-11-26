<?php
// ======================================================
// MENGAKTIFKAN SESSION
// ======================================================
// Session digunakan untuk menyimpan pesan error,
// pesan sukses, dan waktu terakhir submit.
// Harus diletakkan paling atas sebelum ada HTML.
session_start();


// ======================================================
// CEK METHOD HARUS POST
// ======================================================
// $_SERVER["REQUEST_METHOD"] berisi method yang digunakan.
// Kita pastikan hanya menerima data dari method POST
// agar tidak bisa diakses langsung lewat URL.
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ==================================================
    // MENGAMBIL DAN MEMBERSIHKAN DATA INPUT
    // ==================================================
    // trim() digunakan untuk menghapus spasi di awal & akhir.
    // Ini penting agar validasi tidak gagal karena spasi.
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['pesan']);


    // ==================================================
    // VALIDASI NAMA (TIDAK BOLEH KOSONG)
    // ==================================================
    if(empty($nama)){
        
        // Simpan pesan error ke session
        $_SESSION['error'] = "Nama tidak boleh kosong!";
        
        // Kembali ke halaman utama
        header("Location: index.php");
        
        // Hentikan eksekusi program
        exit();
    }


    // ==================================================
    // VALIDASI FORMAT EMAIL
    // ==================================================
    // filter_var() dengan FILTER_VALIDATE_EMAIL
    // digunakan untuk mengecek apakah email valid.
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        
        $_SESSION['error'] = "Format email tidak valid!";
        
        header("Location: index.php");
        exit();
    }


    // ==================================================
    // PROTEKSI ANTI SPAM (MINIMAL 10 DETIK)
    // ==================================================
    // Sistem mengecek apakah user pernah submit sebelumnya.
    if(isset($_SESSION['last_submit'])){
        
        // Hitung selisih waktu sekarang dengan submit terakhir
        $selisih = time() - $_SESSION['last_submit'];

        // Jika kurang dari 10 detik → dianggap spam
        if($selisih < 10){
            
            $_SESSION['error'] = "Tunggu 10 detik sebelum kirim lagi!";
            
            header("Location: index.php");
            exit();
        }
    }

    // ==================================================
    // UPDATE WAKTU TERAKHIR SUBMIT
    // ==================================================
    // time() menghasilkan waktu dalam bentuk timestamp.
    $_SESSION['last_submit'] = time();


    // ==================================================
    // FORMAT DATA YANG AKAN DISIMPAN
    // ==================================================
    // date() digunakan untuk menambahkan tanggal & waktu.
    $tanggal = date("d-m-Y H:i:s");

    // Format penyimpanan:
    // [tanggal] nama | email | pesan
    //
    // PHP_EOL digunakan agar setiap data tersimpan di baris baru.
    $data = "[$tanggal] $nama | $email | $pesan" . PHP_EOL;


    // ==================================================
    // SIMPAN DATA KE FILE guestbook.txt
    // ==================================================
    // FILE_APPEND berarti data ditambahkan di akhir file,
    // bukan menimpa data lama.
    file_put_contents("guestbook.txt", $data, FILE_APPEND);


    // ==================================================
    // SESSION PESAN SUKSES
    // ==================================================
    $_SESSION['success'] = "Selamat Datang Kembali, $nama";


    // ==================================================
    // REDIRECT KEMBALI KE HALAMAN UTAMA
    // ==================================================
    header("Location: index.php");

    // Menghentikan eksekusi agar tidak lanjut ke bawah
    exit();
}
?>