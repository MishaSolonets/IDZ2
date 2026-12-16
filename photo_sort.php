<?php
if ($argc < 2) {
    echo "Використання: php sort_photos.php <шлях_до_папки>\n";
    exit(1);
}

$sourceDir = rtrim($argv[1], "\\/");

if (!is_dir($sourceDir)) {
    echo "Помилка: папку '$sourceDir' не знайдено.\n";
    exit(1);
}
$files = scandir($sourceDir);
$movedCount = 0;

foreach ($files as $file) {
    $filePath = $sourceDir . DIRECTORY_SEPARATOR . $file;

    if (!is_file($filePath)) {
        continue;
    }

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'tif', 'tiff'])) {
        continue;
    }

    $exif = @exif_read_data($filePath);
    $dateStr = $exif['DateTimeOriginal'] ?? $exif['DateTime'] ?? null;

    if ($dateStr) {
        $folderName = str_replace(':', '-', substr($dateStr, 0, 10));
    } else {
        $folderName = 'no_exif';
    }

    $targetDir = $sourceDir . DIRECTORY_SEPARATOR . $folderName;

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $targetPath = $targetDir . DIRECTORY_SEPARATOR . $file;
    if (rename($filePath, $targetPath)) {
        echo "$file -> $folderName/\n";
        $movedCount++;
    } else {
        echo "Не вдалося перемістити: $file\n";
    }
}

echo "Готово! Розподілено файлів: $movedCount\n";