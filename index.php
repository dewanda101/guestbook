<?php 
// ======================================================
// MENGAMBIL FILE HEADER
// ======================================================
// include "header.php" digunakan untuk memanggil
// bagian atas halaman (HTML awal, session_start, CSS, dll).
// Tujuannya agar kode lebih rapi dan tidak berulang.
include "header.php"; 
?>

<?php
// ======================================================
// MENAMPILKAN PESAN SUKSES DARI SESSION
// ======================================================
// Jika sebelumnya ada proses berhasil (misalnya tambah/hapus data),
// maka pesan disimpan di $_SESSION['success'].
// isset() digunakan untuk mengecek apakah session tersebut ada.
if(isset($_SESSION['success'])){
    
    // Menampilkan pesan ke halaman
    echo "<p class='success'>" . $_SESSION['success'] . "</p>";
    
    // unset() digunakan agar pesan hanya muncul 1 kali
    unset($_SESSION['success']);
}

// ======================================================
// MENAMPILKAN PESAN ERROR
// ======================================================
// Sama seperti pesan sukses, tetapi untuk error.
if(isset($_SESSION['error'])){
    
    echo "<p class='error'>" . $_SESSION['error'] . "</p>";
    
    // Hapus session agar tidak tampil terus-menerus
    unset($_SESSION['error']);
}
?>

<!-- ====================================================== -->
<!-- FORM INPUT DATA TAMU -->
<!-- ====================================================== -->
<!-- method="POST" artinya data tidak tampil di URL -->
<!-- action="process.php" artinya data dikirim ke file process.php -->
<form method="POST" action="process.php">

    <!-- Input Nama -->
    <label>Nama:</label>
    <!-- name="nama" adalah nama variabel yang akan diterima di $_POST -->
    <input type="text" name="nama">

    <!-- Input Email -->
    <label>Email:</label>
    <input type="text" name="email">

    <!-- Input Pesan -->
    <label>Pesan:</label>
    <textarea name="pesan"></textarea>

    <br><br>

    <!-- Tombol Submit -->
    <!-- type="submit" untuk mengirim form -->
    <button type="submit" class="btn-submit">Kirim</button>
</form>

<hr>

<h3>Daftar Tamu:</h3>

<?php
// ======================================================
// MENAMPILKAN DATA DARI FILE guestbook.txt
// ======================================================

// Menentukan nama file
$file = "guestbook.txt";

// Mengecek apakah file ada
if(file_exists($file)){

    // ==================================================
    // MEMBACA ISI FILE MENJADI ARRAY
    // ==================================================
    // file() membaca setiap baris dan menyimpannya
    // sebagai elemen array.
    //
    // FILE_IGNORE_NEW_LINES digunakan agar
    // karakter \n tidak ikut terbaca.
    $data = file($file, FILE_IGNORE_NEW_LINES);

    // ==================================================
    // COUNTER JUMLAH TAMU (OPSIONAL)
    // ==================================================
    // count() digunakan untuk menghitung jumlah baris
    // yang berarti jumlah tamu.
    //
    // $jumlah = count($data);
    // echo "<p><strong>Total Tamu: $jumlah</strong></p>";

    // ==================================================
    // LOOP UNTUK MENAMPILKAN SETIAP DATA
    // ==================================================
    // foreach digunakan untuk menampilkan semua tamu.
    // $index adalah nomor urut (0,1,2,3,...)
    // $line adalah isi data per baris.
    foreach($data as $index => $line){

        echo "<div class='guest-item'>";
        
        // Menampilkan isi data (nama | email | pesan | tanggal)
        echo $line;

        // ==================================================
        // TOMBOL HAPUS
        // ==================================================
        // id dikirim lewat URL menggunakan GET.
        // Contoh:
        // delete.php?id=2
        //
        // $index digunakan sebagai penanda baris mana
        // yang akan dihapus.
        echo " <a href='delete.php?id=$index'>
                <button class='btn-delete'>Hapus</button>
               </a>";

        echo "</div>";
    }
}
?>

<?php 
// ======================================================
// MENGAMBIL FILE FOOTER
// ======================================================
// footer.php berisi penutup HTML (</div>, </body>, </html>)
include "footer.php"; 
?>