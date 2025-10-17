<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdminExport implements FromCollection, WithHeadings
{
    public function collection()
    {
    	$model = _adminModels()[request('post')]['class'];
        return $model::all();
    }

    public function headings() : array
    {
    	$model = _adminModels()[request('post')];
    	$columns = \Schema::getColumnListing((new $model['class'])->getTable());
    	return $columns;
    }
}
