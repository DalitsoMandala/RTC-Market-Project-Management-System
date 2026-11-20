<?php

namespace App\Exports\TradeActivity;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class TradeActivityMultiSheet  implements WithMultipleSheets, WithStrictNullComparison
{
     public $template = true;

    public function __construct($template = true)
    {
        $this->template = $template;
    }
    public function sheets(): array
    {
        return [
            'Staff Trained On Potato Seed Multiplication' => new StaffTrainedExport($this->template),
            'Seed Entity Growers' => new SeedEntityExport($this->template),
            'Rainfed Potato Variety Demonstrations' => new RainfedPotatoVarietyExport($this->template),
            'Rainfed Seed Multiplication Farmers' => new RainfedSeedExport($this->template),
            'Irrigated Seed Multiplications' => new IrrigatedSeedExport($this->template),
        ];
    }
}


