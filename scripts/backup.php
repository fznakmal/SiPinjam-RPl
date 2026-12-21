<?php
declare(strict_types=1);
// Backup SQL portable dari database aplikasi. Jadwalkan 1x sehari.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/bootstrap.php';
use App\Core\{App,Database};
$pdo = Database::get();
$folder = dirname(__DIR__) . '/storage/backups';
if (!is_dir($folder)) mkdir($folder,0700,true);
$filename = $folder . '/si_pinjam_' . date('Ymd_His') . '.sql';
$out = fopen($filename,'wb');
if (!$out) throw new RuntimeException('Tidak dapat membuat file backup.');
fwrite($out, "-- SQL backup SI-PINJAM " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\nSET NAMES utf8mb4;\n\n");
$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) continue;
    $quoted = '`' . $table . '`';
    $def = $pdo->query('SHOW CREATE TABLE ' . $quoted)->fetch(PDO::FETCH_NUM);
    fwrite($out, "DROP TABLE IF EXISTS {$quoted};\n" . $def[1] . ";\n");
    $s = $pdo->query('SELECT * FROM ' . $quoted);
    while ($row = $s->fetch(PDO::FETCH_ASSOC)) {
        $cols = array_map(fn($k)=>'`' . $k . '`',array_keys($row));
        $vals = array_map(fn($v)=>$v===null?'NULL':$pdo->quote((string)$v),array_values($row));
        fwrite($out, 'INSERT INTO ' . $quoted . ' (' . implode(',',$cols) . ') VALUES (' . implode(',',$vals) . ");\n");
    }
    fwrite($out,"\n");
}
fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n"); fclose($out);
@chmod($filename,0600);
echo 'Backup tersimpan: ' . $filename . "\n";
