<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('customer.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('customer.text_customer_list'),
            'icon'  => '',
            'href'  => route('customers')
        );

        return view('backend.general.customer', 
            [
                'title'         => __('customer.text_customer'),
                'subtitle'      => __('customer.text_customer_list'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
    }

    public function getCustomers(Request $request)
    {
        $params = [
            'filter' => $request->input('filter'),
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Customer::getDataTable($params);

        $formattedData = $result['data']->map(function ($customer) {
        	if (!empty($customer->image)) {
                $image = Storage::url($customer->image);
            } else {
                $image = Storage::url('uploads/images/no-image.png');
            }

            return [
                'customer_id'       => $customer->customer_id,
                'image'        		=> $image,
                'customer_name'     => $customer->customer_name,
                'phone'     		=> $customer->phone,
                'email'     		=> $customer->email,
                'status'            => $customer->status,
                'edit'              => 'customers/edit?primary_key=' . Crypt::encryptString($customer->customer_id)
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['total'],
            'data' => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = array();

        if (!empty($request->query('primary_key'))) {
            $primary_key = Crypt::decryptString($request->query('primary_key'));
            $customer = Customer::where('customer_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('customer.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('customer.text_add');
        }

        $breadcrumbs[] = array(
            'text'      => __('customer.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('customer.text_customer_list'),
            'icon'  => '',
            'href'  => route('customers')
        );

        $breadcrumbs[] = array(
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        );

        $placeholder = Storage::url('uploads/images/no-image.png');

        if (!empty($customer)) {
            $data['customer_name'] = $customer['customer_name'];
        } else {
            $data['customer_name'] = "";
        }

        if (!empty($customer)) {
            $data['address'] = $customer['address'];
        } else {
            $data['address'] = "";
        }

        if (!empty($customer)) {
            $data['phone'] = $customer['phone'];
        } else {
            $data['phone'] = "";
        }

        if (!empty($customer)) {
            $data['email'] = $customer['email'];
        } else {
            $data['email'] = "";
        }

        if (!empty($customer)) {
            $data['image'] = $customer['image'];
            $data['thumb'] = !empty($customer['image']) ? Storage::url($customer['image']) : $placeholder;
        } else {
            $data['image'] = "";
            $data['thumb'] = $placeholder;
        }

        if (!empty($customer)) {
            $data['status'] = $customer['status'];
        } else {
            $data['status'] = 1;
        }

        $data['placeholder'] = $placeholder;

        return view('backend.general.customer_form', 
            [
                'title'         => __('customer.text_customer'),
                'subtitle'      => $subtitle,
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }

    public function save(Request $request)
    {
        date_default_timezone_set("Asia/Jakarta");

        $json = array();

        if (empty($request->input('customer_name'))) {
            $json['error']['name'] = __('customer.error_name');
        }

        if (!$json) {
            if (empty($request->input('primary_key'))) {
                Customer::create([
                    'customer_name' => $request->input('customer_name'),
                    'address'       => $request->input('address'),
                    'image'         => $request->input('image'),
                    'phone'         => $request->input('phone'),
                    'email'         => $request->input('email'),
                    'status'        => $request->input('status'),
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
                ]);    
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));

                Customer::where('customer_id', $primary_key)->update([
                    'customer_name' => $request->input('customer_name'),
                    'address'       => $request->input('address'),
                    'image'         => $request->input('image'),
                    'phone'         => $request->input('phone'),
                    'email'         => $request->input('email'),
                    'status'        => $request->input('status'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'user_id'       => session('user')['user_id']
                ]);
            }
            
            $json['status'] = 'success';
            $json['message'] = __('customer.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('customer.error_warning');
        }

        return response()->json($json, 200);
    }

    public function delete(Request $request)
    {
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('customer.error_selected');
        }

        if (!$json) {
            $selectedIds = $request->input('selected');

            Customer::whereIn('customer_id', $selectedIds)->delete();

            $json['status'] = 'success';
            $json['message'] = __('customer.text_deleted');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('customer.error_warning');
        }

        return response()->json($json, 200);
    }
}
