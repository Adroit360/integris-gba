<?php

namespace App\Http\Controllers;

use DB;
use Yajra\Datatables\Datatables;
use Yajra\DataTables\EloquentDataTable;
use Illuminate\Http\Request;

class DataTableController extends Controller
{
    public function admin()
    {
        if (array_key_exists(request('post'), _adminModels()) && request()->ajax()) {
        	$m_name = request('post');
        	$model = _adminModels()[request('post')]['class'];
        	$m_table = (new $model)->getTable();

            if (in_array(request('post'), _dataModels())) {
                if (!method_exists($this, $m_name)) return $this->views($model, $m_name);
                else return $this->$m_name($model, $m_table);
            } else $model = $model::query();

            // retrieves query parameters into $where_array
            parse_str(parse_url($_SERVER['HTTP_REFERER'])['query'] ?? '', $where_array);

            $datatable = Datatables::of($model)
                ->addIndexColumn()
                ->addColumn('btns', 'd.btns')
                ->rawColumns(['btns']);

            if ($where_array) { // checks if query parameters exists
                $datatable = $datatable
                    ->filter(function ($query) {
                        parse_str(parse_url($_SERVER['HTTP_REFERER'])['query'] ?? '', $where_array);
                        foreach ($where_array as $k => $v) {
                            $query->where($k, $v);
                        }
                    }, true);
            }

            if ($doesntHave = _adminModels()[request('post')]['doesntHave'] ?? []) {
                $datatable = $datatable
                    ->filter(function ($query) {
                        $doesntHave = _adminModels()[request('post')]['doesntHave'];
                        $query->doesntHave($doesntHave);
                    }, true);
            }
            
            return $datatable->toJson();
        } else abort(404);
    }
    
    public function views($model, $m_name)
    {
        $model = $model::query();

        $datatable =  Datatables::of($model)
            ->addIndexColumn()
            ->addColumn('btns', 'd.btns')->rawColumns(['btns']);

        if ($m_name == 'echambers') {
            $datatable = $datatable
                ->editColumn('members', function($model) {
                    return implode(", ", array_keys($model->members['members'] ?? []));
                }) 
                ->editColumn('pupils', function($model) {
                    return implode(", ", array_keys($model->pupils['juniors'] ?? []));
                });
        }

        return $datatable->toJson();
    }
}
