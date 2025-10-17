<?php

namespace App\Exports;

use App\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LawyersExport implements FromQuery, WithMapping, WithHeadings
{
    public function query()
    {
        $user = new User;
        return $user;
    }

    public function map($user): array
    {
        $bar_number = $user->bar_number;
        $chambers = whichChambers($bar_number);
        $license = $user->license();

        return [
            $user->bar_number,
            $user->fullname(),
            $user->phone,
            $user->email,
            $license ? $license->date_paid : '',
            $chambers ? $chambers->name : '',
            $chambers ? $chambers->cert_number : '',
        ];
    }

    public function headings() : array
    {
    	return [
            'Bar Number',
            'Name',
            'Contact #',
            'e-Mail',
            'Lic Date',
            'Chambers No.',
            'Chambers Name',
        ];
    }
}
