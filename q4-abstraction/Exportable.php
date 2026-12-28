<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 4: Abstraction (Report Exporters)

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}