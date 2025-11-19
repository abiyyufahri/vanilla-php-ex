<?php
// Set header untuk JSON response
header('Content-Type: application/json; charset=utf-8');

session_start();

if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [
        ['id' => 1, 'nim' => '123456', 'nama' => 'John Doe', 'jurusan' => 'Informatika'],
        ['id' => 2, 'nim' => '789012', 'nama' => 'Jane Smith', 'jurusan' => 'Sistem Informasi'],
        ['id' => 3, 'nim' => '345678', 'nama' => 'Bob Wilson', 'jurusan' => 'Teknik Komputer']
    ];
}

// Sanitasi input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Handle request berdasarkan action
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

switch ($action) {
    case 'read':
        // READ - Membaca semua data atau data berdasarkan ID
        $data = $_SESSION['mahasiswa'];
        
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $data = array_filter($data, function($item) use ($id) {
                return $item['id'] == $id;
            });
            $data = array_values($data);
        }
        
        echo json_encode($data);
        break;
        
    case 'create':
        // CREATE - Menambah data baru
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method tidak valid']);
            exit;
        }
        
        $nim = sanitize($_POST['nim'] ?? '');
        $nama = sanitize($_POST['nama'] ?? '');
        $jurusan = sanitize($_POST['jurusan'] ?? '');
        
        if (empty($nim) || empty($nama) || empty($jurusan)) {
            echo json_encode(['success' => false, 'message' => 'Semua field harus diisi!']);
            exit;
        }
        
        // Generate ID baru
        $newId = 1;
        if (!empty($_SESSION['mahasiswa'])) {
            $maxId = max(array_column($_SESSION['mahasiswa'], 'id'));
            $newId = $maxId + 1;
        }
        
        // Tambah data baru ke array session
        $newData = [
            'id' => $newId,
            'nim' => $nim,
            'nama' => $nama,
            'jurusan' => $jurusan
        ];
        
        $_SESSION['mahasiswa'][] = $newData;
        
        echo json_encode(['success' => true, 'message' => 'Data berhasil ditambahkan!']);
        break;
        
    case 'update':
        // UPDATE - Mengupdate data yang ada
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method tidak valid']);
            exit;
        }
        
        $id = intval($_POST['id'] ?? 0);
        $nim = sanitize($_POST['nim'] ?? '');
        $nama = sanitize($_POST['nama'] ?? '');
        $jurusan = sanitize($_POST['jurusan'] ?? '');
        
        if ($id <= 0 || empty($nim) || empty($nama) || empty($jurusan)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid!']);
            exit;
        }
        
        $found = false;
        
        foreach ($_SESSION['mahasiswa'] as $key => $item) {
            if ($item['id'] == $id) {
                $_SESSION['mahasiswa'][$key] = [
                    'id' => $id,
                    'nim' => $nim,
                    'nama' => $nama,
                    'jurusan' => $jurusan
                ];
                $found = true;
                break;
            }
        }
        
        if ($found) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diupdate!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan!']);
        }
        break;
        
    case 'delete':
        // DELETE - Menghapus data
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method tidak valid']);
            exit;
        }
        
        $id = intval($_POST['id'] ?? 0);
        
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid!']);
            exit;
        }
        
        $originalCount = count($_SESSION['mahasiswa']);
        $_SESSION['mahasiswa'] = array_filter($_SESSION['mahasiswa'], function($item) use ($id) {
            return $item['id'] != $id;
        });
        $_SESSION['mahasiswa'] = array_values($_SESSION['mahasiswa']);
        
        if (count($_SESSION['mahasiswa']) < $originalCount) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan!']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
        break;
}
?>
