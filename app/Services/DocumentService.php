<?php

namespace App\Services;

use Spatie\ArrayToXml\ArrayToXml;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentService
{
    public function generateXml(array $data): string
    {
        return ArrayToXml::convert($data, 'dataroot', true, 'UTF-8');
    }

    public function generatePdf(string $view, array $data): string
    {
        return Pdf::loadView($view, $data)
            ->setPaper('A4', 'landscape')
            ->output();
            
    }
}

