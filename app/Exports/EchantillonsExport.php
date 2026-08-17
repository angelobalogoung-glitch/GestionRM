<?php

namespace App\Exports;

use App\Models\Echantillon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EchantillonsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $partie;

    public function __construct($partie) {
        $this->partie = $partie;
    }

    public function collection() {
        return Echantillon::where('partie', $this->partie)->orderByRaw('CAST(rm_numero AS UNSIGNED) ASC')->get();
    }

    public function headings(): array {
        return [
            ['ÉGLISE AFRICAINE DE RÉVEIL - RECUEIL DES GAMMES RM'], // Titre principal
            ['Nom / Référence', 'Numéro RM', 'Gamme', 'Date d\'enregistrement'] // En-têtes des colonnes
        ];
    }

    public function map($row): array {
        return [
            $row->nom_reference,
            $row->rm_numero,
            $row->gamme,
            $row->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet) {
        $sheet->mergeCells('A1:D1'); // Fusionne les cellules pour centrer le titre de l'église
        return [
            1 => ['font' => ['bold' => true, 'size' => 13], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true]],
        ];
    }
}