<?php

namespace App\Exports\MarketingExport;

use App\Exports\AbstractFormExport;
use App\Helpers\DistrictObject;
use Illuminate\Support\Collection;

class MarketingDataExport extends AbstractFormExport
{
    protected function getFormName(): string
    {
        return 'Marketing Form';
    }

    protected function getSheetName(): string
    {
        return 'Marketing Monthly Report';
    }

    protected function getDropdownValidations(): array
    {
        return [
            'E3' => [...DistrictObject::varietiesExport(true)],
            'M3' => [...DistrictObject::districts()],
            'N3' => [...DistrictObject::countries()],
        ];
    }

    protected function queryData(): Collection
    {
        // Return actual data collection when $this->template is false
        return collect([]);
    }
}
