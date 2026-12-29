<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 4 - Abstraction

require_once "Exportable.php";

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $outputFolder = __DIR__ . "/output";

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . "/"
        . $basename . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}
