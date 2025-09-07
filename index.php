<?php
// Daftar file untuk tugas Segitiga
$tugas = [
   "classsegitiga.php" => "Class Segitiga",
   "objeksegitiga.php" => "Objek Segitiga",
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <title>Menu Tugas Segitiga</title>
   <style>
       body { font-family: Times New Roman, sans-serif; margin: 40px; background: #f9f9f9; }
       h1 { color: #333; }
       ul { list-style: none; padding: 0; }
       li { margin: 10px 0; }
       a { text-decoration: none; color: white; background: #28a745; padding: 10px 15px; border-radius: 5px; }
       a:hover { background: #1e7e34; }
   </style>
</head>
<body>
   <h1>File Tugas Segitiga</h1>
   <ul>
       <?php foreach ($tugas as $file => $judul): ?>
           <li><a href="<?= $file ?>" target="_blank"><?= $judul ?></a></li>
       <?php endforeach; ?>
   </ul>
</body>
</html>
