<?php
declare(strict_types=1);
// JALANKAN SEKALI VIA CLI (bukan browser): C:\xampp\php\php.exe scripts\seed.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/bootstrap.php';

use App\Core\Database;
$pdo = Database::get();
$demoUsers = [
    ['Admin Sarpras','admin@sipinjam.test','ADM001','admin','Admin123!'],
    ['Mahasiswa Demo','mahasiswa@sipinjam.test','202343500001','mahasiswa','Demo12345!'],
    ['Dosen Demo','dosen@sipinjam.test','D001234567','dosen','Demo12345!'],
];
$stmt = $pdo->prepare('INSERT INTO users (name,email,identifier,role,password_hash,email_verified_at) VALUES (?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name)');
foreach ($demoUsers as [$name,$email,$nim,$role,$password]) $stmt->execute([$name,$email,$nim,$role,password_hash($password,PASSWORD_DEFAULT)]);

$items = [
    ['RKS-A101','Ruang Kelas A101','Ruang Kelas','Gedung A · Lantai 1',40,1,'Ruang kelas multimedia untuk perkuliahan, diskusi, dan seminar.','AC, LCD projector, 40 kursi, papan tulis.'],
    ['RKS-B202','Ruang Multimedia B202','Ruang Kelas','Gedung B · Lantai 2',35,1,'Ruang kelas yang mendukung pelatihan dan presentasi.','35 kursi, proyektor tetap, audio, koneksi HDMI.'],
    ['AULA-01','Aula Serbaguna Kampus','Aula','Gedung Utama · Lantai 3',250,1,'Aula serbaguna untuk seminar, lokakarya, dan kegiatan akademik.','Panggung, kursi lipat, sound system terpasang, 4 mikrofon.'],
    ['PRJ-001','Proyektor Epson EB-X51','Proyektor','Gudang Sarpras · Gedung A',0,4,'Proyektor portabel untuk presentasi dan perkuliahan.','Resolusi XGA, HDMI, kabel power, remote, tas.'],
    ['PRJ-002','Proyektor BenQ MX560','Proyektor','Gudang Sarpras · Gedung B',0,2,'Proyektor untuk seminar dan ruang kelas.','XGA, HDMI/VGA, kabel power, remote.'],
    ['AUD-001','Sound System Portable','Audio','Gudang Sarpras · Gedung A',0,3,'Sistem pengeras suara untuk acara indoor.','Speaker aktif, 2 mikrofon, kabel audio.'],
    ['AUD-002','Mikrofon Wireless','Audio','Gudang Sarpras · Gedung B',0,6,'Mikrofon nirkabel untuk seminar dan presentasi.','Receiver, adaptor, baterai isi ulang.'],
    ['LPT-001','Lenovo ThinkPad T14','Laptop','Lab Komputer · Gedung A',0,5,'Laptop pinjaman untuk kegiatan akademik.','Core i5, RAM 16GB, SSD 512GB, charger.'],
    ['LPT-002','Laptop ASUS Vivobook','Laptop','Lab Komputer · Gedung B',0,3,'Laptop untuk praktik presentasi dan kegiatan kampus.','RAM 8GB, SSD 512GB, charger, tas.'],
    ['OTH-001','Tripod Kamera','Lainnya','Gudang Sarpras · Gedung A',0,4,'Tripod untuk dokumentasi kegiatan akademik.','Tripod aluminium, tinggi 170 cm, bag.'],
];
$insert = $pdo->prepare('INSERT INTO facilities(code,name,category,location,capacity,unit_total,description,specifications,status) VALUES(?,?,?,?,?,?,?,? ,\'active\') ON DUPLICATE KEY UPDATE name=VALUES(name)');
foreach ($items as $row) $insert->execute($row);

echo "Seed selesai. Akun demo (HANYA lingkungan lokal):\n";
echo " Admin     : admin@sipinjam.test / Admin123!\n";
echo " Mahasiswa : mahasiswa@sipinjam.test / Demo12345!\n";
echo " Dosen     : dosen@sipinjam.test / Demo12345!\n";
echo "Hapus akun demo dan ganti password jika hendak deploy.\n";
