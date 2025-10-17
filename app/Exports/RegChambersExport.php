<?php

namespace App\Exports;

use App\User;
use App\eChambers;
use App\ViewGoodStanding;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class RegChambersExport implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {
        $ech = eChambers::where('exp_date', '<>', '')->get();
        return $ech;
    }

    public function map($ech): array
    {
        $exp = $ech->exp_date;
        $head = User::where('bar_number', $ech->head)->first();
        $deputy = User::where('bar_number', $ech->deputy)->first();

        return [
            $ech->cert_number,
            $ech->name,
            $ech->telephone,
            $ech->email,
            $exp ? $exp->subYear()->format('d/m/Y') : '',
            $head->bar_number ?? '',
            $head->name ?? '',
            $head->phone ?? '',
            $head->email ?? '',
            $deputy->bar_number ?? '',
            $deputy->name ?? '',
            $deputy->phone ?? '',
            $deputy->email ?? '',
        ];
    }

    public function headings() : array
    {
    	return [
            'Chambers No.',
            'Chambers Name.',
            'Contact #',
            'Email',
            "Lic. Date",
            "Bar # (Head)",
            "Name (Head)",
            "Contact # (Head)",
            "Email (Head)",
            "Bar # (Dep. Head)",
            "Name (Dep. Head)",
            "Contact # (Dep. Head)",
            "e-Mail (Dep. Head)"
        ];
    }
}
