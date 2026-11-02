<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Email;
use App\Mail\BroadcastMail;
use App\Helpers\HtmlSanitizer;

class EmailController extends Controller
{
    public function index()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('email.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('email.text_email_list'),
            'icon'  => '',
            'href'  => route('email')
        );

        return view('backend.promotion.email.mail_template', 
            [
                'title'         => __('email.text_email'),
                'subtitle'      => __('email.text_email_list'),
                'breadcrumbs'   => $breadcrumbs
            ]
        );
    }

    public function broadcast()
    {
        $data['breadcrumbs'] = array();
        
        $breadcrumbs[] = array(
            'text'      => __('email.text_broadcast'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('email.text_broadcast'),
            'icon'  => '',
            'href'  => route('mail.broadcast')
        );

        return view('backend.promotion.email.mail_broadcast', 
            [
                'title'         => __('email.text_broadcast'),
                'subtitle'      => __('email.text_email_list'),
                'breadcrumbs'   => $breadcrumbs,
                'templates'     => Email::getMailTemplates(),
                'customers'     => Email::getCustomers()
            ]
        );
    }

    public function getTemplates(Request $request)
    {
        $params = [
            'filter' => $request->input('filter'),
            'search' => $request->input('search.value'),
            'start' => $request->input('start'),
            'length' => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection' => $request->input('order.0.dir'),
        ];

        $result = Email::getDataTable($params);

        $formattedData = $result['data']->map(function ($template) {
            return [
                'template_id'       => $template->template_id,
                'template_name'     => $template->template_name,
                'full_name'         => $template->full_name,
                'created_at'        => $template->created_at,
                'edit'              => 'mailtemplate/edit?primary_key=' . Crypt::encryptString($template->template_id)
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
            $template = Email::where('template_id', $primary_key)->first();
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('email.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('email.text_add');
        }

        $breadcrumbs[] = array(
            'text'      => __('email.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home'
        );

        $breadcrumbs[] = array(
            'text'  => __('email.text_email_list'),
            'icon'  => '',
            'href'  => route('email')
        );

        $breadcrumbs[] = array(
            'text'  => $subtitle,
            'icon'  => '',
            'href'  => ''
        );

        if (!empty($template)) {
            $data['template_name'] = $template['template_name'];
        } else {
            $data['template_name'] = "";
        }

        if (!empty($template)) {
            $data['content'] = $template['content'];
        } else {
            $data['content'] = "";
        }

        return view('backend.promotion.email.mail_template_form', 
            [
                'title'         => __('email.text_email'),
                'subtitle'      => $subtitle,
                'breadcrumbs'   => $breadcrumbs,
                'data'          => $data
            ]
        );
    }

    public function save(Request $request)
    {
        $json = array();

        if (empty($request->input('template_name'))) {
            $json['error']['name'] = __('email.error_name');
        }

        if (empty($request->input('content'))) {
            $json['error']['content'] = __('email.error_content');
        }

        if (!$json) {
            $userId = auth()->id() ?? session('user.user_id') ?? 1;
            $cleanContent = HtmlSanitizer::clean($request->input('content'));

            if (empty($request->input('primary_key'))) {
                Email::create([
                    'template_name' => $request->input('template_name'),
                    'content'       => $cleanContent,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                    'user_id'       => $userId
                ]);    
            } else {
                $primary_key = Crypt::decryptString($request->input('primary_key'));

                Email::where('template_id', $primary_key)->update([
                    'template_name' => $request->input('template_name'),
                    'content'       => $cleanContent,
                    'updated_at'    => now(),
                    'user_id'       => $userId
                ]);
            }
            
            $json['status'] = 'success';
            $json['message'] = __('email.text_success');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('email.error_warning');
        }

        return response()->json($json, 200);
    }

    public function submit(Request $request)
    {
        $json = [];

        $template_id = $request->input('template_id');
        $customers   = $request->input('customer_id');

        if (empty($template_id)) {
            $json['error']['template'] = __('email.error_template');
        }

        if (empty($customers)) {
            $json['error']['customer'] = __('email.error_customer');
        }

        if (!$json) {
            $template = DB::table('mail_template')
                ->where('template_id', $template_id)
                ->first();

            if (!$template) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Template email tidak ditemukan.',
                ], 404);
            }

            $customerList = DB::table('customers')
                ->whereIn('customer_id', (array) $customers)
                ->where('status', 1)
                ->get();

            foreach ($customerList as $customer) {
                $content = str_replace(
                    ['{customer_name}', '{email}'],
                    [$customer->customer_name, $customer->email],
                    $template->content
                );

                Mail::to($customer->email)->queue(new BroadcastMail($template->template_name, $content));
            }

            $json['status'] = 'success';
            $json['message'] = 'Broadcast berhasil dikirim ke ' . count($customerList) . ' customer';
        } else {
            $json['status'] = 'error';
            $json['message'] = 'Ada error validasi';
        }

        return response()->json($json);
    }

    public function delete(Request $request)
    {
        $json = array();

        if (empty($request->input('selected'))) {
            $json['error']['warning'] = __('email.error_selected');
        }

        if (!$json) {
            $selectedIds = (array) $request->input('selected');

            Email::whereIn('template_id', $selectedIds)->delete();

            $json['status'] = 'success';
            $json['message'] = __('email.text_deleted');
        } else {
            $json['status'] = 'error';
            $json['message'] = __('email.error_warning');
        }

        return response()->json($json, 200);
    }

    /**
     * Upload an image from Summernote editor to public storage instead of embedding Base64.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/images/emails', $filename, 'public');

            return response()->json([
                'status'  => 'success',
                'url'     => Storage::url($path),
                'message' => 'Image uploaded successfully',
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'No image uploaded',
        ], 400);
    }
}
