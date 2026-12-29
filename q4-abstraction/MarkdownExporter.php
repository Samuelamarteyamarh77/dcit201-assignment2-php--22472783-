<?php

// Samuel Amartey-Amarh 22472783

declare(strict_types=1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "|";

        foreach ($columns as $column) {
            $header .= " --- |";
        }

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
