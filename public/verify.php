<?php
$data = json_decode(file_get_contents("php://input"), true);

$kode_input = $data['kode'];
$pdf_file = $data['pdf'];
$pendamping = $data['pendamping'];

// Baca JSON yang sama
$json = json_decode(file_get_contents("data_sekolah.json"), true);

// Cari pendamping yang cocok
$kode_benar = null;
foreach ($json as $item) {
    foreach ($item['pendamping'] as $i => $nama) {
        if ($nama === $pendamping) {
            $kode_benar = $item['verification_codes'][$i];
            break;
        }
    }
}

if ($kode_benar === null) {
    echo json_encode(["success" => false, "message" => "Pendamping tidak ditemukan"]);
    exit;
}

if ($kode_input !== $kode_benar) {
    echo json_encode(["success" => false, "message" => "Kode verifikasi salah"]);
    exit;
}

// Jika benar → kirim URL aman
echo json_encode([
    "success" => true,
    "download_url" => "pdf_files/" . urlencode($pdf_file)
]);
