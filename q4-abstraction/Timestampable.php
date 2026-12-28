<?php
declare(strict_types=1);

// Name: Okondu Fortune Chibuikem
// Student ID: 22492506
// Question 4: Abstraction (Report Exporters)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}