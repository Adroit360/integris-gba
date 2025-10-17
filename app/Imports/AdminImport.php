<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AdminImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $model = _adminModels()[request('post')];
        $m_class = array_key_exists('upclass', $model) ? 'upclass' : 'class';

        $cols = _getTableColumns($model, false);
        $headings = [];

        foreach ($cols as $col) {
            if (in_array($col, excelImportIgnore())) continue;
            $headings[$col] = $row[$col] ?? '';
        }

        return new $model[$m_class] ($headings);
    }
}