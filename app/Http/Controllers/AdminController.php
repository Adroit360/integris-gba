<?php

namespace App\Http\Controllers;

use Excel;
use App\Setting;
use App\Exports\AdminExport;
use App\Exports\OrdersExport;
use App\Imports\AdminImport;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dash()
    {
        return redirect('/admin/whitelist');
    }

    public function passReset(Request $request)
    {
        $user = \App\User::find($request->user_id);
        $user->password = bcrypt('password'); $user->save();
        return redirect()->back()->with('success', 'Password Reset Successful');
    }

    public function deluser(Request $request)
    {
        $user = \App\User::find($request->user_id);
        $user->delete();
        return redirect()->back()->with('success', 'User Deleted Successfully');
    }

    public function delpost(Request $request)
    {
        $m_name = request('post');
        if (array_key_exists($m_name, _adminModels())) {
            $m_class = array_key_exists('upclass', _adminModels()[$m_name]) ? 'upclass' : 'class';
            $post = _adminModels()[$m_name][$m_class]::find(request('id'));
            if ($post) {
                $post->delete();
                return redirect()->back()->with('success', 'Post Deleted Successfully');
            }
        } else abort(404);
    }

    public function index()
    {
    	$p_title = request('post');
        if (array_key_exists($p_title, _adminModels())) {
            $model = _adminModels()[request('post')];
        } else abort(404);

        $posts = $model['class'];
        $p_title = $model['trans'] ?? ucfirst($p_title);

        $columns = _getTableColumns($model);

        if(($model['edit_fields'] ?? [])) {
            $edit_columns = getEditFields($model);
        } else $edit_columns = null;

        $show_btns = $model['show_btns'] ?? [];

        return view('admin.index', compact('posts', 'columns', 'p_title', 'model', 'show_btns', 'edit_columns'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function otherSettings()
    {
        return view('admin.other_settings');
    }

    public function upOtherSettings(Request $request)
    {
        $us = $request->except('_token');
        foreach ($us as $k => $v) {
            Setting::updateOrCreate(['name' => $k])
                ->settings()->apply($v);
        }
        return redirect()->back()->with('success', "Settings Updated Successfully");
    }

    public function upSettings(Request $request)
    {
        $us = $request->except('_token');
        $settings = [];

        foreach ($us as $k => $v) {
            foreach (locatorSettings() as $key) {
                $settings[$k][$key] = in_array($key, array_keys($v));
            }
        }

        Setting::where('name', 'locator')->first()->settings()->apply($settings);

        return redirect()->back()->with('success', "Settings Updated Successfully");
    }

    public function store(Request $request)
    {
        $p_title = request('post');
        if (array_key_exists($p_title, _adminModels())) {
            $request->validate(_adminModels()[$p_title]['validate'] ?? []);
            $m_class = array_key_exists('upclass', _adminModels()[$p_title]) ? 'upclass' : 'class';

            if ($request->file('upfile')) {
                $request->validate(['upfile' => uploadFileRules()]);
                $up = $request->file('upfile');
                $file = uniqid().$up->getClientOriginalName();
                $up->storeAs('public', $file);
                $request = new Request($request->all());
                $request->merge(['upfile' => $file]);
            }

            foreach (_adminModels()[request('post')]['default'] ?? [] as $k => $v) {
                parse_str(parse_url($_SERVER['HTTP_REFERER'])['query'] ?? '', $url_params);
                if (array_key_exists($k, $url_params)) {
                    $request->merge([$k => $url_params[$k]]);
                } else {
                    $request->merge([$k => $v]);
                }
            }
            return _adminModels()[request('post')][$m_class]::create($request->all());
        } else abort(404);
    }

    public function ajax(Request $request)
    {
        $m_name = request('post');
        if (array_key_exists($m_name, _adminModels())) {
            // if seperate update class exists
            $m_class = array_key_exists('upclass', _adminModels()[$m_name]) ? 'upclass' : 'class';
            return _adminModels()[request('post')][$m_class]::find(request('id'));
        } else abort(404);
    }

    public function update(Request $request)
    {
        $m_name = request('post');
        if (array_key_exists($m_name, _adminModels())) {
            // if seperate update class exists
            $m_class = array_key_exists('upclass', _adminModels()[$m_name]) ? 'upclass' : 'class';
            $post = _adminModels()[$m_name][$m_class]::find(request('id'));

            // if approved_by
            if ($request->approved_by) {
                $post->approved_by = $request->user()->bar_number;
                $request->merge(['approved_by' => request()->user()->bar_number]);

                if ($m_name != 'orders') {
                    $details = [
                        [
                            "description"   => $post->transaction->description ?? ($post->getTable() == 'conf_pays' ? 'Payment for Conference Registration' : 'GhBar Association Payment'),
                            "amount"        => $post->amount,
                        ],
                    ];

                    if ($post->add_amount) {
                        $details[] = [
                            "description"   => $post->add_amount_details,
                            "amount"        => $post->add_amount,
                        ];
                    }

                    $receipt = $this->createReceipt($post->user, $details[0]['description'], $details);
                    if ($m_name != 'shop') $post->receipt_id = $receipt->id;
                    else $post->date_paid = now();
                } else {
                    if (in_array($post->post_type, backOrders())) {
                        $back_action = $post->post_type . 'Back';
                        $this->$back_action($post);
                    }
                    $post->date_paid = now();
                }
                $post->status = 1; $post->save();
            }

            if ($request->role_id) {
                $post->role_id = $request->role_id ?? 0;
                $post->save();
            }

            $post->update($request->all());

            return 'Successful';
        } else abort(404);
    }

    public function excel()
    {
        if (request('post') == 'orders') {
            return Excel::download(new OrdersExport, request('post').'.xlsx', \Maatwebsite\Excel\Excel::CSV, [
                'Content-Type' => 'text/csv',
            ]);
        }

        return Excel::download(new AdminExport, request('post').'.xlsx');
    }

    public function exports($id)
    {
        $exp = _exportsLinks()[$id];
        return Excel::download($exp['class'], $exp['trans'] . '.xlsx');
    }

    public function prodedit(\App\Product $product)
    {
        return view('admin.prodedit', compact('product'));
    }

    public function prodsave(Request $request, \App\Product $product)
    {
        $product->update($request->all());
        return redirect('/admin/products');
    }

    public function import()
    {
        $model = _adminModels()[request('post')];
        $m_class = array_key_exists('upclass', _adminModels()[request('post')]) ? 'upclass' : 'class';
        $model[$m_class]::query()->truncate();
        Excel::import(new AdminImport, request()->file('excel'));
        return redirect()->back();
    }
}
