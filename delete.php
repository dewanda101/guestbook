<?php
// ================================
// Memulai Session
// ================================
// Session digunakan untuk menyimpan pesan sementara
// seperti notifikasi "Data berhasil dihapus!"
session_start();


// ================================
// Mengecek apakah ada parameter 'id' di URL
// ================================
// Contoh URL saat tombol hapus diklik:
// delete.php?id=2
// Jika parameter id ada, maka proses hapus dijalankan
if(isset($_GET['id'])){

    // Menentukan nama file yang digunakan sebagai database
    $file = "guestbook.txt";

    // ================================
    // Mengecek apakah file guestbook.txt ada
    // ================================
    // Jika file tidak ada, maka tidak bisa menghapus data
    if(file_exists($file)){

        // ================================
        // Membaca seluruh isi file menjadi array
        // ================================
        // Fungsi file() akan membaca setiap baris
        // dan menyimpannya sebagai elemen array
        // Contoh hasil:
        // $data[0] = "Budi|budi@gmail.com|Halo\n"
        // $data[1] = "Ani|ani@gmail.com|Hai\n"
        $data = file($file);

        // ================================
        // Mengambil nilai id dari URL
        // ================================
        // id ini adalah index array
        // Misalnya id=1 berarti hapus data ke-2
        $id = $_GET['id'];

        // ================================
        // Menghapus baris berdasarkan index
        // ================================
        // unset() akan menghapus elemen array tertentu
        // Contoh: unset($data[1]);
        // Maka data ke-2 akan hilang dari array
        unset($data[$id]);

        // ================================
        // Menulis ulang isi file
        // ================================
        // Karena file tidak bisa menghapus baris langsung,
        // maka kita tulis ulang seluruh file TANPA data yang dihapus
        //
        // implode("", $data)
        // Menggabungkan kembali array menjadi string
        // "" berarti tidak ada pemisah tambahan
        file_put_contents($file, implode("", $data));

        // ================================
        // Menyimpan pesan sukses ke Session
        // ================================
        // Pesan ini nanti akan ditampilkan di index.php
        $_SESSION['success'] = "Data berhasil dihapus!";
    }
}


// ================================
// Redirect kembali ke halaman utama
// ================================
// Setelah proses selesai, user diarahkan ke index.php
header("Location: index.php");

// Menghentikan eksekusi script agar tidak ada kode lain yang berjalan
exit();
?>