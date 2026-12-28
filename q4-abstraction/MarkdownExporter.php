<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 4: Abstraction (Report Exporters)

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $heading . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}