# Materi Presentasi Proyek Inventaris Laravel

### **1. Struktur Database (Migration)**

**Penjelasan:**
Di Laravel, kita tidak membuat tabel langsung di database. Kita menggunakan file khusus yang disebut **Migration**. Migration ini seperti "resep" atau "blueprint" untuk membangun struktur database kita. Keuntungannya, jika ada teman setim Anda yang ingin mengerjakan proyek ini, dia hanya perlu menjalankan satu perintah untuk membuat semua tabel yang sama persis seperti yang Anda punya.

**Kode yang Ditampilkan:**
File migrasi: `database/migrations/xxxx_create_inventaris_table.php`

```php
// database/migrations/xxxx_create_inventaris_table.php

public function up(): void
{
    Schema::create('inventaris', function (Blueprint $table) {
        $table->id(); // Membuat kolom 'id' sebagai Primary Key Auto Increment
        $table->string('kode_barang')->unique(); // Kolom teks, harus unik
        $table->string('nama_barang'); // Kolom teks biasa
        $table->integer('jumlah'); // Kolom untuk angka
        $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat']); // Kolom pilihan
        $table->string('lokasi'); // Kolom teks biasa
        $table->timestamps(); // Membuat kolom 'created_at' dan 'updated_at' otomatis
    });
}
```
**Cara Menjelaskan:** "Ini adalah file migrasi saya. Di dalam fungsi `up`, saya mendefinisikan semua kolom untuk tabel `inventaris` seperti `kode_barang`, `nama_barang`, dan lainnya. Setelah file ini dibuat, saya menjalankan perintah `php artisan migrate`, dan Laravel secara otomatis membuatkan tabel ini di database MySQL saya."

---

### **2. Proses Create (Menambah Data Baru)**

**Penjelasan:**
Proses penambahan data melibatkan dua langkah utama:
1.  **Menampilkan Form (`create`)**: Controller menyiapkan halaman formulir kosong.
2.  **Menyimpan Data (`store`)**: Setelah pengguna mengisi form dan menekan "Submit", data dikirim ke Controller untuk divalidasi dan disimpan ke database.

**Kode yang Ditampilkan:**

*   **Controller (`app/Http/Controllers/InventarisController.php`)**:
    ```php
    // 1. Menampilkan form kosong
    public function create()
    {
        return view('inventaris.create'); // Hanya menampilkan file view create.blade.php
    }

    // 2. Menyimpan data yang dikirim dari form
    public function store(Request $request)
    {
        // Validasi: memastikan semua data diisi dengan benar
        $request->validate([
            'kode_barang' => 'required|unique:inventaris',
            'nama_barang' => 'required',
            // ... validasi lainnya
        ]);

        // Menyimpan semua data dari request ke database menggunakan Model Inventaris
        Inventaris::create($request->all());

        // Mengarahkan kembali ke halaman utama dengan pesan sukses
        return redirect()->route('inventaris.index')
                       ->with('success', 'Barang berhasil ditambahkan.');
    }
    ```

*   **View (`resources/views/inventaris/create.blade.php`)**:
    ```html
    <form action="{{ route('inventaris.store') }}" method="POST">
        @csrf
        <!-- ... semua input field seperti nama_barang, jumlah, dll. ... -->
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    ```

**Cara Menjelaskan:** "Saat pengguna menekan tombol 'Tambah Barang', method `create` di controller akan dipanggil untuk menampilkan halaman form. Setelah form diisi dan disubmit, data dikirim ke method `store`. Di sini, data divalidasi dulu, lalu disimpan ke database menggunakan model `Inventaris`. Jika berhasil, pengguna akan kembali ke halaman utama."

---

### **3. Proses Read (Menampilkan Data)**

**Penjelasan:**
Proses ini juga ada dua: menampilkan semua data dalam bentuk tabel (`index`) dan menampilkan detail satu data saja (`show`).

**Kode yang Ditampilkan:**

*   **Controller (`app/Http/Controllers/InventarisController.php`)**:
    ```php
    // 1. Mengambil semua data untuk ditampilkan di tabel
    public function index()
    {
        // Mengambil semua data dari tabel inventaris, diurutkan dari yang terbaru
        $inventaris = Inventaris::latest()->paginate(5); 
        
        // Mengirim data tersebut ke view 'index'
        return view('inventaris.index', compact('inventaris'));
    }

    // 2. Menampilkan detail satu barang
    public function show(Inventaris $inventari) // Laravel otomatis mencari data berdasarkan ID
    {
        return view('inventaris.show', compact('inventari'));
    }
    ```

*   **View (`resources/views/inventaris/index.blade.php`)**:
    ```html
    @foreach ($inventaris as $item)
    <tr>
        <td>{{ $item->kode_barang }}</td>
        <td>{{ $item->nama_barang }}</td>
        <!-- ... kolom lainnya ... -->
    </tr>
    @endforeach
    ```

**Cara Menjelaskan:** "Untuk halaman utama, method `index` mengambil semua data inventaris dari database, lalu mengirimkannya ke `index.blade.php`. Di file view ini, saya menggunakan perulangan `@foreach` untuk menampilkan setiap baris data di dalam tabel."

---

### **4. Proses Update (Mengubah Data)**

**Penjelasan:**
Mirip seperti *Create*, proses *Update* juga butuh dua langkah:
1.  **Menampilkan Form Edit (`edit`)**: Menampilkan form yang sudah terisi data lama.
2.  **Memperbarui Data (`update`)**: Menyimpan perubahan data ke database.

**Kode yang Ditampilkan:**

*   **Controller (`app/Http/Controllers/InventarisController.php`)**:
    ```php
    // 1. Menampilkan form dengan data yang akan diubah
    public function edit(Inventaris $inventari)
    {
        return view('inventaris.edit', compact('inventari'));
    }

    // 2. Menyimpan perubahan
    public function update(Request $request, Inventaris $inventari)
    {
        $request->validate([ /* ... validasi ... */ ]);

        $inventari->update($request->all()); // Memperbarui data yang ada

        return redirect()->route('inventaris.index')
                       ->with('success', 'Barang berhasil diperbarui.');
    }
    ```

*   **View (`resources/views/inventaris/edit.blade.php`)**:
    ```html
    <form action="{{ route('inventaris.update', $inventari->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Method khusus untuk update -->

        <input type="text" name="nama_barang" value="{{ $inventari->nama_barang }}">
        <!-- ... input lainnya ... -->
    </form>
    ```

**Cara Menjelaskan:** "Saat tombol 'Edit' diklik, method `edit` akan mengambil data barang yang dipilih dan menampilkannya di form. Pengguna bisa mengubah data, dan saat disubmit, data dikirim ke method `update`. Method ini akan memvalidasi dan menyimpan perubahan ke database."

---

### **5. Proses Delete (Menghapus Data)**

**Penjelasan:**
Proses ini paling sederhana. Pengguna menekan tombol "Delete", lalu Controller akan langsung menghapus data dari database berdasarkan ID-nya.

**Kode yang Ditampilkan:**

*   **Controller (`app/Http/Controllers/InventarisController.php`)**:
    ```php
    public function destroy(Inventaris $inventari)
    {
        $inventari->delete(); // Perintah untuk menghapus data

        return redirect()->route('inventaris.index')
                       ->with('success', 'Barang berhasil dihapus.');
    }
    ```
*   **View (`resources/views/inventaris/index.blade.php`)**:
    ```html
     <form action="{{ route('inventaris.destroy',$item->id) }}" method="POST">
        @csrf
        @method('DELETE') <!-- Method khusus untuk delete -->
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>
    ```

**Cara Menjelaskan:** "Tombol delete sebenarnya adalah sebuah form kecil. Saat diklik, ia akan memanggil method `destroy` di controller. Method ini langsung menjalankan perintah `delete()` pada data yang dipilih, lalu mengarahkan pengguna kembali ke halaman utama."

---

### **6. Tantangan dan Solusi**

**Penjelasan:**
Setiap proyek pasti ada tantangannya. Ini menunjukkan bahwa Anda belajar dari masalah.

*   **Tantangan 1: Error "No application encryption key"**
    *   **Masalah:** "Setelah proyek selesai dibuat, aplikasi tidak bisa dibuka dan menampilkan error kunci enkripsi. Ini terjadi karena setiap aplikasi Laravel butuh kunci unik untuk keamanan, dan kuncinya belum dibuat."
    *   **Solusi:** "Saya menyelesaikan ini dengan menjalankan perintah `php artisan key:generate` di terminal. Perintah ini secara otomatis membuat kunci unik dan menyimpannya di file `.env`, sehingga aplikasi bisa berjalan normal."

*   **Tantangan 2: Halaman Utama Menampilkan Halaman Default Laravel**
    *   **Masalah:** "Awalnya, saat mengakses alamat utama web, yang muncul adalah halaman selamat datang Laravel, bukan aplikasi inventaris saya. Aplikasi inventaris hanya bisa diakses jika saya menambahkan `/inventaris` di URL."
    *   **Solusi:** "Saya memperbaikinya dengan mengubah file `routes/web.php`. Saya mengubah rute utama (`/`) agar tidak lagi menampilkan `view('welcome')`, tetapi langsung mengalihkan (`redirect`) ke rute `inventaris.index`. Dengan begitu, pengguna langsung disambut oleh aplikasi inventaris."
