<?php

namespace App\Exports;

use App\User;
use App\ViewGoodStanding;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class GoodLawyersExport implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {

        $user = ViewGoodStanding::pluck('bar_number')->map(function($bn) {
            return User::where('bar_number', $bn)->first();
        })->reject(function($u) {
            return is_null($u);
        });
        // $user = User::take(10)->get();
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
