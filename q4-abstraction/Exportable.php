<?php
// Samuel Amartey-Amarh 22472783

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
