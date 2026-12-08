<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found.');
}

$namauser = 'Mariescha User';
$username = 'marieschauser';
$password = 'KlinikMariescha#2026';
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

if ($passwordHash === false) {
    throw new RuntimeException('Password gagal diamankan.');
}

$koneksi = require __DIR__ . '/koneksi.php';
$stmt = $koneksi->prepare(
    'UPDATE user SET namauser = ?, password = ? WHERE username = ?'
);

if (!$stmt) {
    throw new RuntimeException('Gagal menyiapkan reset akun: ' . $koneksi->error);
}

$stmt->bind_param('sss', $namauser, $passwordHash, $username);
if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    $koneksi->close();
    throw new RuntimeException('Password akun gagal diperbarui: ' . $error);
}

$updated = $stmt->affected_rows > 0;
$stmt->close();

if (!$updated) {
    $stmt = $koneksi->prepare(
        "INSERT INTO user (namauser, username, password, nohp, alamat, foto)
         VALUES (?, ?, ?, '', '', '')"
    );

    if (!$stmt) {
        $error = $koneksi->error;
        $koneksi->close();
        throw new RuntimeException('Gagal menyiapkan pembuatan akun: ' . $error);
    }

    $stmt->bind_param('sss', $namauser, $username, $passwordHash);
    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        $koneksi->close();
        throw new RuntimeException('Akun gagal dibuat: ' . $error);
    }
    $stmt->close();
}

$stmt = $koneksi->prepare('SELECT password FROM user WHERE username = ?');
if (!$stmt) {
    $error = $koneksi->error;
    $koneksi->close();
    throw new RuntimeException('Gagal memverifikasi akun: ' . $error);
}
$stmt->bind_param('s', $username);
if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    $koneksi->close();
    throw new RuntimeException('Verifikasi akun gagal: ' . $error);
}
$account = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$account || !password_verify($password, $account['password'])) {
    $koneksi->close();
    throw new RuntimeException('Password akun tidak cocok setelah disimpan.');
}

$koneksi->close();
echo "Akun siap digunakan.\n";
echo "Username: {$username}\n";
echo "Password: {$password}\n";
