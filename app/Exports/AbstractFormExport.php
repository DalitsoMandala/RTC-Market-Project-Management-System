<?php

namespace App\Exports;

use App\Traits\ExportStylingTrait;
use App\Traits\FormEssentials;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

abstract class AbstractFormExport implements FromCollection, WithHeadings, WithTitle, WithStrictNullComparison, ShouldAutoSize, WithEvents
{
    use ExportStylingTrait;
    use FormEssentials;

    public bool $template = false;
    protected array $validationTypes = [];

    /**
     * Form key in FormEssentials (e.g., 'Marketing Form').
     */
    abstract protected function getFormName(): string;

    /**
     * Sheet title and sub-key in FormEssentials (e.g., 'Marketing Monthly Report').
     */
    abstract protected function getSheetName(): string;

    /**
     * Return actual export rows when $this->template is false.
     */
    abstract protected function queryData(): Collection;

    /**
     * Map cell coordinates to dropdown arrays: ['E3' => [...], 'M3' => [...]].
     * Override in child classes that need Excel data validations.
     */
    protected function getDropdownValidations(): array
    {
        return [];
    }

    public function __construct(bool $template = false)
    {
        $this->template        = $template;
        $this->validationTypes = $this->forms[$this->getFormName()][$this->getSheetName()] ?? [];
    }

    public function collection(): Collection
    {
        if ($this->template) {
            return collect([]);
        }

        return $this->queryData();
    }

    public function headings(): array
    {
        return [
            array_keys($this->validationTypes),
            array_values($this->validationTypes),
        ];
    }

    public function title(): string
    {
        return $this->getSheetName();
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn (AfterSheet $event) => $this->handleAfterSheet($event),
        ];
    }

    protected function handleAfterSheet(AfterSheet $event): void
    {
        $sheet         = $event->sheet->getDelegate();
        $highestColumn = $sheet->getHighestColumn();

        $this->applyHeaderStyles($sheet, $highestColumn);

        foreach ($this->getDropdownValidations() as $cell => $options) {
            $this->setDataValidations($options, $cell, $sheet);
        }
    }

    protected function applyHeaderStyles(Worksheet $sheet, string $highestColumn): void
    {
        // Row 1: Column titles
        $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
            ],
        ]);

        // Row 2: Validation / format hints
        $sheet->getStyle("A2:{$highestColumn}2")->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FF0000'],
                'bold'  => true,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFFC5'],
            ],
        ]);
    }
}
