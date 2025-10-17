<?php

namespace App\Exports;

use App\User;
use App\eChambers;
use App\ViewGoodStanding;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportTest implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {
        $ech = eChambers::where('exp_date', '<>', '')->get();
        $membs = $ech->map(function($ec) {
            $members = collect(ch_juniors($ec))->keys();
            $mems = $members->map(function($bn) use ($ec) {
                $u = userLawyer($bn) ?? new User;
                $u->chambers = $ec;
                $u->bar_number = $bn;
                return $u;
            });
            return $mems;
        });

        return $membs->flatten();
    }

    public function map($user): array
    {
        $ech = $user->chambers;

        $exp = $ech->exp_date;
        $head = userLawyer($ech->head);
        $deputy = userLawyer($ech->deputy);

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
            $user->bar_number,
            $user->fullname() ?? '',
            $user->phone,
            $user->email,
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
            "e-Mail (Dep. Head)",
            "e-Mail (Dep. Head)",
            'Member Bar #',
            'Name',
            'Contact #',
            'e-Mail',
        ];
    }
}
