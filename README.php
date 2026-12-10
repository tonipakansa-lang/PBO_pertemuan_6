# PBO Pertemuan 6
## Abstraction dan Polymorphism

### 1. Abstract Class

Abstract class adalah class dasar yang tidak dapat dibuat menjadi objek secara langsung. Abstract class digunakan sebagai kerangka bagi class turunannya.

Pada program ini, BangunDatar merupakan abstract class yang memiliki method luas(), keliling(), dan nama().

Class Lingkaran, Persegi, Segitiga, dan PersegiPanjang mewarisi BangunDatar dan wajib mengimplementasikan seluruh abstract method tersebut.

### 2. Interface

Interface merupakan kontrak yang berisi deklarasi method yang wajib diterapkan oleh class yang menggunakannya.

Pada program ini terdapat interface Notifikasi dengan method kirim(string $pesan).

Interface tersebut diimplementasikan oleh tiga class:
- Email
- WhatsApp
- SMS

Ketiganya memiliki cara pengiriman berbeda, tetapi menggunakan method yang sama.

### 3. Polymorphism

Polymorphism adalah kemampuan objek berbeda untuk menjalankan method yang sama dengan perilaku berbeda.

Pada program ini, fungsi kirimSemua() menerima array berisi berbagai objek notifikasi.

Fungsi tersebut memanggil method kirim() tanpa harus mengetahui jenis objeknya.

### 4. Kapan Memilih Abstract Class dan Interface?

Abstract Class dipilih ketika beberapa class memiliki hubungan pewarisan dan membutuhkan kerangka dasar serta kode bersama.

Contohnya, Lingkaran, Persegi, Segitiga, dan PersegiPanjang memiliki kerangka yang sama, yaitu BangunDatar.

Interface dipilih ketika beberapa class berbeda perlu memiliki kemampuan atau kontrak method yang sama, tetapi tidak harus memiliki hubungan pewarisan.

Contohnya, Email, WhatsApp, dan SMS sama-sama memiliki kemampuan mengirim notifikasi.

### Kesimpulan

Abstract class digunakan untuk membangun kerangka dasar class turunan, sedangkan interface digunakan untuk menentukan kontrak kemampuan. Polymorphism memungkinkan objek berbeda menjalankan method yang sama dengan perilaku masing-masing.
