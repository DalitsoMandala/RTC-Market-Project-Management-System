<?php

namespace App\Exports\TradeActivity;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Exports\AbstractFormExport;
use App\Helpers\DistrictObject;
use Illuminate\Support\Collection;

class StaffTrainedExport extends AbstractFormExport
{
    protected function getFormName(): string
    {
        return 'Staff Trained On Potato Seed Multiplication';
    }

    protected function getSheetName(): string
    {
        return 'Staff Trained On Potato Seed Multiplication';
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
