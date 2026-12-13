# Konteks & Aturan Proyek: Nusa Les Calistung

## 1. Gambaran Umum
Aplikasi web manajemen bimbingan belajar **Nusa Les Calistung** dengan pola **MVC (Model-View-Controller)** sederhana menggunakan PHP OOP dan **MySQLi Object**.

## 2. Teknologi & Batasan Wajib (Kepatuhan Modul BD & PL)
- **Backend:** PHP Berorientasi Objek (OOP) pola **MVC** menggunakan **MySQLi Object** (`new mysqli(...)`), *Inheritance* (`BaseModel`, `BaseController`), *Encapsulation* (`protected mysqli $db`), *Exception Handling* (`try-catch-finally`, `ValidationException`, `DatabaseException`, `mysqli_report`), **Prepared Statement** (`prepare()`, `bind_param()`, `execute()`, `get_result()`), dan **Transaksi** (`begin_transaction()`, `commit()`, `rollback()`).
- **Kredensial DB Aplikasi:** User non-root `nusa_app` (`SELECT, INSERT, UPDATE, DELETE`) dengan charset `utf8mb4`.
- **Frontend:** HTML dasar tanpa framework CSS (JANGAN gunakan Bootstrap atau Tailwind). Output HTML wajib di-escape dengan `ViewHelper::e()`.
- **Styling:** Satu file CSS eksternal (`style.css`) tema **Clean Modern Academic UI** (pure native CSS).

## 3. Struktur Folder & File (MVC)
- `config/Database.php`: Koneksi MySQLi Object (`Database`).
- `app/bootstrap.php`: Loader MVC, session, & global exception handler.
- `app/Core.php`: `ValidationException`, `DatabaseException`, `ViewHelper`, `Auth`.
- `app/Models/`: `BaseModel` (abstract), `AuthModel`, `MuridModel`, `KehadiranModel`, `JurnalModel`, `PembayaranModel`.
- `app/Controllers/`: `BaseController` (abstract), `AuthController`, `AdminController`, `OrtuController`.
- `app/Views/`: Tampilan HTML murni (`publik/`, `admin/`, `ortu/`).
- Entry point tipis: `index.php`, `daftar.php`, `login.php`, `logout.php`, `admin/*.php`, `ortu/index.php`.
- `database.sql` & `style.css`.
