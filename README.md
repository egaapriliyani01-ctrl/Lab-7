# Praktikum Pemrograman Berorientasi Objek (PHP)

- **Nama:** Ega Apriliani
- **NIM:** 24.24.032958
- **Kelas:** B (Online)
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Perbedaan Gaya Prosedural dan OOP (Pertemuan 1)
1. **Pengorganisasian data dan perilaku:** Gaya prosedural memisahkan data array dengan fungsi pengolahnya, sedangkan OOP menyatukan properti dan method dalam satu `class` (`Buku`).
2. **Keterbacaan dan skalabilitas:** Pada OOP, objek lebih mudah dikembangkan dengan aturan/method spesifik tanpa mengubah banyak blok perulangan di luar struktur data.
3. **Penggunaan kembali kode:** OOP mempermudah pembuatan banyak instance dengan struktur yang seragam melalui `constructor`, sedangkan gaya prosedural lebih mengandalkan manipulasi array asosiatif secara berulang.

## Kapan Memilih Abstract Class vs Interface (Pertemuan 6)
- Gunakan **`abstract class`** ketika beberapa class turunan memiliki hubungan pewarisan ("is-a") yang erat dan berbagi properti atau implementasi method dasar yang sama (misalnya `BangunDatar`).
- Gunakan **`interface`** ketika class yang tidak harus sejenis perlu mematuhi kontrak method yang sama ("can-do") agar dapat diproses secara polimorfik (misalnya `Notifikasi` pada `EmailNotifikasi`, `WhatsAppNotifikasi`, dan `SmsNotifikasi`).
