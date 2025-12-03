<?php
// admin.php
include 'koneksi.php';

// Menangani operasi CRUD
$table  = isset($_GET['table'])  ? $_GET['table']  : 'users';
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id     = isset($_GET['id'])     ? $_GET['id']     : 0;

// Daftar tabel yang valid untuk navigasi
$valid_tables = ['users', 'biodata', 'pendidikan', 'pengalaman', 'keahlian', 'publikasi', 'aside', 'footer'];
// Daftar tabel anak yang memiliki Foreign Key ke 'users' (membutuhkan NIM yang terdaftar)
$tables_with_fk = ['biodata', 'pendidikan', 'pengalaman', 'keahlian', 'publikasi', 'aside', 'footer']; 

// --- DEBUG & ERROR REPORTING ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- 1. FUNGSI FILE UPLOAD ---
/**
 * Menangani proses upload file (foto/gambar).
 * @param string $field_name Nama field dari $_FILES.
 * @param string|null $old_file_name Nama file lama (untuk di-unlink saat update).
 * @return string|null Nama file baru atau nama file lama, atau null jika gagal.
 */
function handleFileUpload($field_name, $old_file_name = null) {
    global $conn;
    
    // Jika tidak ada file di-upload atau ada error
    if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] != UPLOAD_ERR_OK) {
        return $old_file_name; // Pertahankan file lama atau kembalikan null jika CREATE
    }

    $file_name = $_FILES[$field_name]['name'];
    $file_tmp  = $_FILES[$field_name]['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $upload_dir = 'foto/'; 

    // Cek ekstensi
    if (!in_array($file_ext, $allowed_ext)) {
        echo "<script>Swal.fire('Gagal Upload!', 'Ekstensi file tidak diizinkan. Hanya JPG, JPEG, PNG, GIF.', 'error');</script>";
        return null; // Upload gagal
    }

    // Buat folder jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Buat nama unik
    $new_file_name = time() . '_' . basename($file_name);
    $upload_path = $upload_dir . $new_file_name;

    if (move_uploaded_file($file_tmp, $upload_path)) {
        // Hapus file lama jika ada dan berbeda dari yang baru
        if ($old_file_name && $old_file_name != $new_file_name && file_exists($upload_dir . $old_file_name)) {
            unlink($upload_dir . $old_file_name);
        }
        return $new_file_name;
    } else {
        echo "<script>Swal.fire('Gagal!', 'Gagal memindahkan file ke folder tujuan. Cek izin folder \"foto/\".', 'error');</script>";
        return null;
    }
}


/* ========================= 2. CREATE / UPDATE LOGIC ========================= */
if (isset($_POST['simpan']) || isset($_POST['update'])) {
    
    $is_update = isset($_POST['update']);
    $update_id = $is_update ? $_POST['id'] : null;

    $fields = [];
    $update_clause = [];
    $bind_types = '';
    $bind_values = [];

    // Ambil data lama untuk UPDATE (diperlukan untuk password dan file)
    $old_data = [];
    if ($is_update) {
        $result_old = mysqli_query($conn, "SELECT * FROM `$table` WHERE id = " . (int)$update_id);
        $old_data = mysqli_fetch_assoc($result_old);
    }
    
    // Looping POST data
    foreach($_POST as $key => $value) {
        if($key != 'simpan' && $key != 'update' && $key != 'id' && $key != 'password_confirm'){
            
            // Khusus untuk field 'password'
            if($key == 'password' && $table == 'users') {
                if ($is_update && empty($value)) {
                    continue; // Jika update dan password kosong, lewati (gunakan password lama)
                }
                
                $hashed_password = password_hash($value, PASSWORD_DEFAULT);
                $fields[] = "`$key`";
                $update_clause[] = "`$key` = ?";
                $bind_types .= 's';
                $bind_values[] = $hashed_password;
                
            } else {
                // Semua field lainnya
                $fields[] = "`$key`";
                $update_clause[] = "`$key` = ?";
                $bind_types .= 's'; 
                $bind_values[] = $value;
            }
        }
    }
    
    // Looping FILE data (untuk foto/gambar)
    $file_fields_desc = mysqli_query($conn, "DESCRIBE `$table`");
    $file_fields = [];
    while($col = mysqli_fetch_assoc($file_fields_desc)) {
        if(preg_match('/(foto|gambar|image)/i', $col['Field'])) {
            $file_fields[] = $col['Field'];
        }
    }

    foreach($file_fields as $key) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] == UPLOAD_ERR_OK) {
            $old_file_name = $old_data[$key] ?? null;
            $new_file_name = handleFileUpload($key, $old_file_name);
            
            if ($new_file_name) {
                $fields[] = "`$key`";
                $update_clause[] = "`$key` = ?";
                $bind_types .= 's';
                $bind_values[] = $new_file_name;
            } else {
                 // Jika upload gagal, hentikan proses (handleFileUpload sudah menampilkan SweetAlert)
                 exit; 
            }
        }
    }


    if ($is_update) {
        // QUERY UPDATE
        $sql = "UPDATE `$table` SET " . implode(', ', $update_clause) . " WHERE id = ?";
        $bind_types .= 'i';
        $bind_values[] = $update_id;
        $success_msg = 'Data berhasil diperbarui!';
        $fail_msg = 'Gagal memperbarui data!';
    } else {
        // QUERY INSERT
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO `$table` (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        $success_msg = 'Data berhasil ditambahkan!';
        $fail_msg = 'Gagal menambahkan data!';
    }
    
    // Eksekusi Query menggunakan Prepared Statements
    $stmt = mysqli_prepare($conn, $sql);
    
    if($stmt) {
        // Memastikan tipe dan nilai dikemas dengan benar
        call_user_func_array('mysqli_stmt_bind_param', array_merge([$stmt, $bind_types], $bind_values));
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                Swal.fire({
                    icon: 'success', 
                    title: 'Berhasil!', 
                    text: '$success_msg',
                    timer: 2000, 
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'admin.php?table=$table';
                });
            </script>";
        } else {
            // Tampilkan error database jika gagal eksekusi (termasuk Foreign Key)
            echo "<script>Swal.fire('Error Database!', '" . mysqli_error($conn) . "', 'error');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
         // Tampilkan error database jika gagal prepare statement
        echo "<script>Swal.fire('Error Prepare!', '" . mysqli_error($conn) . "', 'error');</script>";
    }
}


/* ========================= 3. DELETE LOGIC ========================= */
if ($action == 'delete' && $id) {
    // Ambil data lama untuk menghapus file fisik
    $result_old = mysqli_query($conn, "SELECT * FROM `$table` WHERE id = " . (int)$id);
    $old_data = mysqli_fetch_assoc($result_old);

    // Query DELETE
    $sql = "DELETE FROM `$table` WHERE id = " . (int)$id;
    if (mysqli_query($conn, $sql)) {
        
        // Hapus file fisik jika ada
        if ($old_data) {
            foreach ($old_data as $key => $value) {
                if (preg_match('/(foto|gambar|image)/i', $key) && !empty($value)) {
                    $file_path = 'foto/' . $value;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }

        echo "<script>
            Swal.fire({
                icon: 'success', 
                title: 'Berhasil!', 
                text: 'Data berhasil dihapus!',
                timer: 2000, 
                showConfirmButton: false
            }).then(() => {
                window.location.href = 'admin.php?table=$table';
            });
        </script>";
    } else {
        // Error handling untuk foreign key
        if(strpos(mysqli_error($conn), 'foreign key constraint fails') !== false) {
             echo "<script>
                Swal.fire({
                    icon: 'error', 
                    title: 'Gagal Hapus!', 
                    text: 'Data ini tidak dapat dihapus karena masih digunakan (terhubung/relasi) di tabel lain. Hapus data terkait terlebih dahulu atau atur ON DELETE CASCADE di database.',
                    confirmButtonColor: '#2196F3'
                });
            </script>";
        } else {
            echo "<script>Swal.fire('Error Database!', '" . mysqli_error($conn) . "', 'error');</script>";
        }
    }
}


/* ========================= 4. READ/TAMPIL DATA & FORM (EDIT) LOGIC ========================= */

// Ambil struktur kolom tabel
$result_columns = mysqli_query($conn, "DESCRIBE `$table`");
$columns = [];
$display_columns = [];
if($result_columns) {
    while($col = mysqli_fetch_assoc($result_columns)) {
        $columns[] = $col;
        if($col['Field'] != 'id' && $col['Field'] != 'created_at' && $col['Field'] != 'updated_at') {
            // Sembunyikan password di tampilan data list
            if($table == 'users' && $col['Field'] == 'password') continue; 
            $display_columns[] = $col;
        }
    }
} else {
    die("Error: Tabel `$table` tidak ditemukan atau terjadi error: " . mysqli_error($conn));
}

// Ambil data untuk form EDIT
$edit_data = null;
if ($action == 'edit' && $id) {
    $result_edit = mysqli_query($conn, "SELECT * FROM `$table` WHERE id = " . (int)$id);
    if($result_edit && mysqli_num_rows($result_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($result_edit);
    } else {
        $action = ''; // Batalkan aksi edit jika ID tidak ditemukan
    }
}

// Ambil semua data untuk TAMPILAN LIST
$data_list = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY id DESC");


// Cek apakah tabel memiliki Foreign Key ke 'users'
$has_fk_to_users = in_array($table, $tables_with_fk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - CRUD | <?= strtoupper($table) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* CSS Tema Dark & Futuristic - Mengadopsi style dari index.php */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

:root {
    --primary: #6366f1; /* Biru Neon */
    --primary-dark: #4f46e5;
    --secondary: #8b5cf6; /* Ungu */
    --accent: #10b981;
    --dark: #0f172a; /* Background Utama */
    --darker: #0a0f1e;
    --dark-light: #1e293b; /* Card/Container Background */
    --light: #f1f5f9; /* Teks Putih Pucat */
    --gray: #94a3b8;
    --success: #22d3ee;
    --danger: #f43f5e; /* Merah Neon untuk Hapus */
    --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    --hover-shadow: 0 15px 35px rgba(99, 102, 241, 0.2);
    --glow: 0 0 20px rgba(99, 102, 241, 0.3);
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

/* Background Utama Dark */
body { 
    background: var(--darker); 
    color: var(--light); 
    min-height: 100vh; 
    padding: 20px; 
} 

.container { 
    display: grid; 
    grid-template-columns: 1fr 3fr; 
    gap: 20px; 
    max-width: 1400px; 
    margin: 0 auto; 
}

/* NAV TABS - Sidebar Style */
.nav-tabs {
    background: var(--dark-light);
    border-radius: 12px;
    padding: 15px;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(99, 102, 241, 0.2); /* Border Biru Muda */
}

.nav-tabs h3 {
    color: var(--primary); 
    padding-bottom: 10px;
    margin-bottom: 10px;
    border-bottom: 2px solid var(--dark);
    font-size: 1.2em;
    font-weight: 700;
}

.nav-tabs ul { list-style: none; }
.nav-tabs ul li a {
    text-decoration: none;
    color: var(--gray);
    font-weight: 500;
    font-size: .9em;
    padding: 10px 12px;
    margin: 5px 0;
    display: block;
    border-radius: 8px;
    transition: var(--transition);
}

/* Hover effect */
.nav-tabs ul li a:hover {
    background: rgba(99, 102, 241, 0.1); 
    color: var(--light);
}

/* Active tab style - Menggunakan Gradient */
.nav-tabs ul li a.active {
    background: var(--gradient); 
    color: white;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
}

/* FORM & DATA SECTION */
.form-data-container { display: flex; flex-direction: column; gap: 20px; }
.form-section, .data-section { 
    background: var(--dark-light); 
    padding: 30px; 
    border-radius: 12px; 
    box-shadow: var(--card-shadow); 
    border: 1px solid rgba(99, 102, 241, 0.2); 
}

h2 { 
    color: var(--primary); 
    margin-bottom: 20px; 
    padding-bottom: 10px; 
    border-bottom: 2px solid var(--dark); 
    font-weight: 700; 
}

.form-group { margin-bottom: 18px; }
label { 
    font-weight: 500; 
    color: var(--light); 
    margin-bottom: 5px; 
    display: block; 
    font-size: .9em; 
}

input[type=text], input[type=date], input[type=url], input[type=file], input[type=email], input[type=password], input[type=number], textarea, select {
    width: 100%; 
    padding: 10px 14px; 
    border: 1px solid var(--gray); 
    border-radius: 6px; 
    font-size: 14px; 
    transition: var(--transition); 
    outline: none;
    background: var(--dark); /* Input Background Dark */
    color: var(--light);
}

/* Focus Input */
input:focus, textarea:focus, select:focus { 
    border-color: var(--primary); 
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3); 
    background: var(--dark);
}

textarea { resize: vertical; min-height: 100px; }

/* TOMBOL DASAR */
.btn {
    padding: 10px 18px; 
    border-radius: 8px; 
    font-weight: 600; 
    cursor: pointer; 
    transition: var(--transition); 
    border: none;
    font-size: 0.9em;
}

/* 1. Tombol Primary (Tambah/Simpan) - Menggunakan Gradient */
.btn-primary { 
    background: var(--gradient); 
    color: white; 
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
} 
.btn-primary:hover { 
    background: var(--gradient-dark); 
    transform: translateY(-2px);
} 

/* 2. Tombol Danger (Hapus) - Merah Neon */
.btn-danger { 
    background: var(--danger); 
    color: white; 
    box-shadow: 0 4px 10px rgba(244, 63, 94, 0.3);
} 
.btn-danger:hover { 
    background: #d92d4f; 
    transform: translateY(-2px);
} 

/* 3. Tombol Warning (Ubah) - Menggunakan Primary (Biru Neon) */
.btn-warning { 
    background: var(--primary); 
    color: white; 
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
} 
.btn-warning:hover { 
    background: var(--primary-dark); 
    transform: translateY(-2px);
} 

/* TABLE */
.data-section table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 20px; 
    font-size: .9em; 
}

.data-section th, .data-section td { 
    padding: 12px 15px; 
    border-bottom: 1px solid var(--dark); /* Garis pemisah antar baris */
    text-align: left; 
    vertical-align: middle; 
} 

/* Header Tabel */
.data-section th { 
    background: var(--dark); /* Header lebih gelap */ 
    color: var(--primary); /* Teks Primary */
    font-weight: 600; 
    border-top: 1px solid rgba(99, 102, 241, 0.1);
}

.data-section tbody tr:hover {
    background-color: rgba(99, 102, 241, 0.05); /* Hover baris */
}

.action-buttons {
    white-space: nowrap; 
}

/* Tombol Aksi dalam Tabel (Ubah/Hapus) */
.action-buttons a {
    margin-right: 8px; 
    text-decoration: none; 
    display: inline-block; 
    padding: 6px 12px; 
    border-radius: 6px;
    font-size: 0.85em; 
    font-weight: 600;
}

/* Link Ubah di Tabel */
.action-buttons a.btn-warning { 
    background: var(--primary); 
    color: white;
}

/* Link Hapus di Tabel */
.action-buttons a.btn-danger { 
    background: var(--danger); 
    color: white;
}

/* Responsive */
@media(max-width:992px){
    .container{ grid-template-columns:1fr; }
    .data-section{ overflow-x:auto; }
    .data-section table{ min-width:800px; }
}

/* Tambahan: FK Warning menggunakan warna accent (hijau/cyan) */
.fk-warning{
    background:rgba(16, 185, 129, 0.2); 
    border-left:4px solid var(--accent); 
    padding:12px; 
    border-radius:6px; 
    margin-bottom:15px; 
    color:var(--success); 
    font-size:.85em;
}
</style>
</head>
<body>

<div style="max-width:1400px; margin:0 auto 20px;">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard Admin Profil Mahasiswa</h1>
    <a href="index.php" style="font-size:14px; text-decoration:none; color:#1565c0;"><i class="fas fa-arrow-left"></i> Kembali ke Profil</a>
</div>

<div class="container">
    <div class="nav-tabs">
        <h3><i class="fas fa-database"></i> Kelola Tabel</h3>
        <ul>
            <?php foreach($valid_tables as $t): ?>
                <li><a href="admin.php?table=<?= $t ?>" class="<?= $t == $table ? 'active' : '' ?>">
                    <i class="fas fa-table"></i> <?= strtoupper($t) ?>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="form-data-container">
        <div class="form-section">
            <h2><?= $edit_data ? '<i class="fas fa-edit"></i> Edit Data ID: ' . $id : '<i class="fas fa-plus-circle"></i> Form Input Data' ?></h2>
            <?php if($has_fk_to_users && !$edit_data): ?>
                <div class="fk-warning">
                    <i class="fas fa-exclamation-triangle"></i> <strong>PENTING:</strong> Pastikan NIM sudah terdaftar di menu **USERS** sebelum menambahkan data di tabel ini!
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="<?= $edit_data ? 'update' : 'simpan' ?>" value="1">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                <?php endif; ?>

                <?php
                // Tentukan field yang required
                $required_fields = [];
                foreach($columns as $col){
                    if($col['Null'] == 'NO' && $col['Field'] != 'id' && !strpos($col['Type'], 'timestamp')){
                        $required_fields[] = $col['Field'];
                    }
                }
                ?>

                <?php foreach($columns as $col): ?>
                    <?php if($col['Field']!='id' && $col['Field']!='created_at' && $col['Field']!='updated_at'): ?>
                        <div class="form-group">
                            <?php
                                $field_name = $col['Field'];
                                $label = strtoupper(str_replace('_', ' ', $field_name));
                                // Penanda required hanya ditampilkan jika tidak sedang edit, agar user bisa update sebagian field
                                $is_required = in_array($field_name, $required_fields) && !$edit_data;

                                // Tentukan tipe input
                                $field_type = 'text';
                                if(strpos($col['Type'], 'int') !== false || strpos($col['Type'], 'decimal') !== false) $field_type = 'number';
                                if(strpos($col['Type'], 'date') !== false) $field_type = 'date';
                                if(strpos($col['Field'], 'email') !== false) $field_type = 'email';
                                if(strpos($col['Field'], 'password') !== false) $field_type = 'password';
                                if(strpos($col['Field'], 'link') !== false || strpos($col['Field'], 'website') !== false) $field_type = 'url';
                                if(preg_match('/(foto|gambar|image)/i', $col['Field'])) $field_type = 'file';
                                if(strpos($col['Type'], 'text') !== false) $field_type = 'textarea';
                                
                                // Ambil nilai saat ini untuk form edit
                                $current_value = $edit_data[$field_name] ?? '';
                            ?>

                            <label class="<?= $is_required ? 'required' : '' ?>">
                                <?= $label ?>
                                <?php if($has_fk_to_users && preg_match('/(nim|mahasiswa)/i', $field_name)): ?>
                                    <span style="color: #FF9800; font-size: 0.8em;">(Wajib ada di Users)</span>
                                <?php endif; ?>
                            </label>

                            <?php if($field_type == 'textarea'): ?>
                                <textarea name="<?= $field_name ?>" id="<?= $field_name ?>" placeholder="Masukkan <?= strtolower($label) ?>" <?= $is_required ? 'required' : '' ?>><?= htmlspecialchars($current_value) ?></textarea>

                            <?php elseif($field_type == 'file'): ?>
                                <input type="file" name="<?= $field_name ?>" id="<?= $field_name ?>" <?= ($is_required && empty($current_value)) ? 'required' : '' ?>>
                                <?php if($edit_data && !empty($current_value)): ?>
                                    <small style="display:block; margin-top:5px;">File saat ini: **<?= htmlspecialchars($current_value) ?>**. Kosongkan jika tidak ingin mengubah.</small>
                                    <?php if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $current_value)): // Tampilkan gambar hanya jika ekstensi gambar: ?>
                                        <img src="foto/<?= $current_value ?>" width="100" style="margin-top:10px; border-radius:4px;">
                                    <?php endif; ?>
                                <?php endif; ?>

                            <?php elseif($field_name == 'role' && $table == 'users'): ?>
                                <select name="role" id="role" <?= $is_required ? 'required' : '' ?>>
                                    <option value="admin" <?=($current_value=='admin'?'selected':'') ?>>Admin</option>
                                    <option value="mahasiswa" <?=($current_value=='mahasiswa'?'selected':'') ?>>Mahasiswa</option>
                                </select>

                            <?php elseif($field_type == 'password' && $table == 'users'): ?>
                                <input type="password" name="<?= $field_name ?>" id="<?= $field_name ?>" placeholder="<?= $edit_data ? 'Kosongkan jika tidak ingin mengubah' : 'Masukkan password' ?>" <?= $is_required ? 'required' : '' ?> autocomplete="new-password">

                            <?php else: ?>
                                <input type="<?= $field_type ?>" name="<?= $field_name ?>" id="<?= $field_name ?>" value="<?= htmlspecialchars($current_value) ?>" placeholder="Masukkan <?= strtolower($label) ?>" <?= $is_required ? 'required' : '' ?>>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas <?= $edit_data ? 'fa-save' : 'fa-plus' ?>"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Data' ?>
                </button>
                <?php if($edit_data): ?>
                    <a href="admin.php?table=<?= $table ?>" class="btn btn-danger" style="display:inline-block; margin-left:10px;"><i class="fas fa-times"></i> Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="data-section">
            <h2><i class="fas fa-list"></i> Data Tabel: <?= strtoupper($table) ?> (<?= mysqli_num_rows($data_list) ?>)</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <?php foreach($display_columns as $col): ?>
                                <th><?= strtoupper(str_replace('_', ' ', $col['Field'])) ?></th>
                            <?php endforeach; ?>
                            <th>KELOLA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($data_list)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <?php foreach($display_columns as $col): ?>
                                    <td>
                                        <?php if(preg_match('/(foto|gambar|image)/i', $col['Field']) && !empty($row[$col['Field']])): ?>
                                            <img src="foto/<?= $row[$col['Field']] ?>" width="50" style="border-radius:4px;" alt="Image">
                                        <?php elseif(strpos($col['Type'], 'date') !== false && $row[$col['Field']]): ?>
                                            <?= date('d M Y', strtotime($row[$col['Field']])) ?>
                                        <?php else: ?>
                                            <?= htmlspecialchars(substr($row[$col['Field']] ?? '', 0, 50)) . (strlen($row[$col['Field']] ?? '') > 50 ? '...' : '') ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="action-buttons">
                                    <a href="admin.php?table=<?= $table ?>&action=edit&id=<?= $row['id'] ?>" class="btn-warning"><i class="fas fa-edit"></i> Ubah</a>
                                    <a href="admin.php?table=<?= $table ?>&action=delete&id=<?= $row['id'] ?>"
                                        class="btn-danger delete-btn" 
                                        data-id="<?= $row['id'] ?>"
                                        data-table="<?= $table ?>">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php if (mysqli_num_rows($data_list) == 0): ?>
                <p style="text-align:center; margin-top:20px;">Belum ada data di tabel **<?= strtoupper($table) ?>**.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Logic konfirmasi delete via SweetAlert
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.onclick = function(e) {
            e.preventDefault();
            const deleteUrl = this.href;

            Swal.fire({
                title: 'Konfirmasi Hapus Data',
                text: "Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#2196F3',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Lanjutkan ke PHP untuk proses delete
                    window.location.href = deleteUrl;
                }
            });
        };
    });
});
</script>
</body>
</html>