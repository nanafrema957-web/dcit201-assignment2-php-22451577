<?php

declare(strict_types=1);

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 4 - Abstraction

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        return $output . "\n";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(
                " | ",
                array_values($row)
            ) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
