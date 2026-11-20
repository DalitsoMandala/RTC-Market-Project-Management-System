<?php

namespace App\Exports\TradeActivity;

use App\Exports\AbstractFormExport;
use App\Helpers\DistrictObject;
use Illuminate\Support\Collection;

class RainfedSeedExport extends AbstractFormExport
{
    protected function getFormName(): string
    {
        return 'Rainfed Seed Multiplication Farmers';
    }

    protected function getSheetName(): string
    {
        return 'Rainfed Seed Multiplication Farmers';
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
