<?php
// ======================================================
// MEMULAI SESSION
// ======================================================
// session_start() digunakan untuk mengaktifkan session.
// Session berfungsi untuk menyimpan data sementara
// seperti pesan sukses, pesan error, atau nama user.
//
// Penting:
// Harus diletakkan PALING ATAS sebelum ada HTML,
// jika tidak akan muncul error:
// "Cannot modify header information"
session_start();
?>

<!DOCTYPE html>
<!-- ====================================================== -->
<!-- DEKLARASI TIPE DOKUMEN -->
<!-- ====================================================== -->
<!-- Memberi tahu browser bahwa ini menggunakan HTML5 -->
<html>

<head>
    
    <!-- ================================================== -->
    <!-- JUDUL HALAMAN -->
    <!-- ================================================== -->
    <!-- Judul ini tampil di TAB browser, bukan di isi halaman -->
    <title>Simple File-Based Guestbook</title>

    <!-- ================================================== -->
    <!-- MENGHUBUNGKAN FILE CSS -->
    <!-- ================================================== -->
    <!-- rel="stylesheet" artinya file ini adalah file CSS -->
    <!-- href berisi lokasi file CSS -->
    <!-- Path absolut digunakan agar CSS pasti terbaca -->
    <!-- Pastikan file style.css ada di folder guestbook -->
    <link rel="stylesheet" href="http://localhost/guestbook/style.css">

</head>

<body>

<!-- ====================================================== -->
<!-- CONTAINER UTAMA -->
<!-- ====================================================== -->
<!-- <div> adalah pembungkus (container) -->
<!-- class="container" digunakan untuk styling di CSS -->
<!-- Biasanya untuk mengatur lebar, warna background, dll -->
<div class="container">

    <!-- ================================================== -->
    <!-- JUDUL HALAMAN YANG TERLIHAT DI WEBSITE -->
    <!-- ================================================== -->
    <!-- <h2> adalah heading ukuran sedang -->
    <!-- Ini tampil sebagai judul utama di halaman -->
    <h2>📖 Buku Tamu Sederhana</h2>

    <!-- ================================================== -->
    <!-- GARIS PEMISAH -->
    <!-- ================================================== -->
    <!-- <hr> digunakan untuk membuat garis horizontal -->
    <!-- Biasanya untuk memisahkan judul dan isi -->
    <hr>