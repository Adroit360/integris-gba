<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;


class OrdersExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $start_date = request()->start_date;
        $end_date = request()->end_date ?? now();

        return DB::select( DB::raw("
            SELECT orders.id,
                orders.id as uuid,
                products.name as transaction,
                IF (orders.desc IS NOT NULL, TRIM('\"' FROM JSON_EXTRACT(`desc`, '$.orders[0].item')), regions.name) as remarks,
                IF (
                    orders.post_type = 'chambers',
                    e_chambers.name,
                    CONCAT(white_lists.last_name, ', ', white_lists.first_name)
                ) as name,
                orders.bar_number,
                orders.product_id,
                orders.amount,
                IF(orders.status = 1, 'Paid', 'Pending') as status,
                IF(orders.status = 1, IF(method = 1, 'Electronic', 'Manual') , '') as method,
                CONCAT(w.last_name, ', ', w.first_name) as approved_by,
                orders.notes,
                orders.delivery,
                orders.date_paid,
                orders.post_type,
                orders.year,
                orders.sub_type,
                orders.cert_number,
                orders.created_at,
                orders.updated_at
            FROM `orders`
            LEFT JOIN products ON orders.product_id = products.id
            LEFT JOIN e_chambers ON orders.post_id = e_chambers.id
            LEFT JOIN white_lists ON orders.bar_number = white_lists.bar_number
            LEFT JOIN white_lists w ON orders.approved_by = w.bar_number
            LEFT JOIN regions ON regions.id = TRIM('\"' FROM JSON_EXTRACT(orders.meta, '$.region'))
            WHERE (orders.created_at BETWEEN '$start_date' AND '$end_date')
        ") );
    }

    public function headings() : array
    {
        $model = _adminModels()[request('post')];
        $columns = \Schema::getColumnListing((new $model['class'])->getTable());
        return $columns;
    }
}
