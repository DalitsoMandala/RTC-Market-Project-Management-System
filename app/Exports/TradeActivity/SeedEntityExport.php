<?php

namespace App\Exports\TradeActivity;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\AbstractFormExport;
use App\Helpers\DistrictObject;
use Illuminate\Support\Collection;

class SeedEntityExport extends AbstractFormExport
{
    protected function getFormName(): string
    {
        return 'Seed Entity Growers';
    }

    protected function getSheetName(): string
    {
        return 'Seed Entity Growers';
    }

    protected function getDropdownValidations(): array
    {
        return [

        ];
    }

    protected function queryData(): Collection
    {
        // Return actual data collection when $this->template is false
        return collect([]);
    }
}
