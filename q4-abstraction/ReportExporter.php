<?php
//Samuel Amartey-Amarh 22472783
declare(strict_types=1);

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];

        $columns = [];

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }

        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}
