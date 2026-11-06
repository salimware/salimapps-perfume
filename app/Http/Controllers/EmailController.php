<?php

namespace App\Http\Controllers;

use App\Helpers\HtmlSanitizer;
use App\Mail\BroadcastMail;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Email;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text' => __('email.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('email.text_email_list'),
                'icon' => '',
                'href' => route('email'),
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.promotion.email.mail_template', [
            'title'       => __('email.text_email'),
            'subtitle'    => __('email.text_email_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
        ]);
    }

    public function broadcast()
    {
        $breadcrumbs = [
            [
                'text' => __('email.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('email.text_broadcast'),
                'icon' => '',
                'href' => route('mail.broadcast'),
            ],
        ];

        return view('backend.promotion.email.mail_broadcast', [
            'title'       => __('email.text_broadcast'),
            'subtitle'    => __('email.text_broadcast_subtitle'),
            'breadcrumbs' => $breadcrumbs,
            'templates'   => Email::getMailTemplates(),
            'customers'   => Email::getCustomers(),
        ]);
    }

    public function getTemplates(Request $request): JsonResponse
    {
        $params = [
            'filter'           => $request->input('filter'),
            'search'           => $request->input('search.value'),
            'start'            => $request->input('start'),
            'length'           => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection'   => $request->input('order.0.dir'),
        ];

        $result = Email::getDataTable($params);

        $formattedData = $result['data']->map(function ($template) {
            $encId = Crypt::encryptString((string) $template->template_id);

            return [
                'template_id'   => $template->template_id,
                'primary_key'   => $encId,
                'template_name' => $template->template_name,
                'full_name'     => $template->full_name ?? $template->user_name ?? 'Admin',
                'created_at'    => $template->created_at,
                'edit'          => route('template.edit') . '?primary_key=' . urlencode($encId),
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['total'],
            'data'            => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = [];
        $subtitle = __('email.text_add');
        $template = null;

        if (!empty($request->query('primary_key'))) {
            try {
                $primaryKey = Crypt::decryptString($request->query('primary_key'));
                $template = Email::where('template_id', $primaryKey)->first();
                $data['primary_key'] = $request->query('primary_key');
                $subtitle = __('email.text_edit');
            } catch (\Throwable $e) {
                return redirect()->route('email')->with('error', 'ID templat surel tidak valid.');
            }
        } else {
            $data['primary_key'] = "";
        }

        $breadcrumbs = [
            [
                'text' => __('email.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('email.text_email_list'),
                'icon' => '',
                'href' => route('email'),
            ],
            [
                'text' => $subtitle,
                'icon' => '',
                'href' => '',
            ],
        ];

        if (!empty($template)) {
            $data['template_name'] = $template->template_name;
            $data['content']       = $template->content;
        } else {
            $data['template_name'] = "";
            $data['content']       = "";
        }

        return view('backend.promotion.email.mail_template_form', [
            'title'       => __('email.text_email'),
            'subtitle'    => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data'        => $data,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $name = trim((string) $request->input('template_name', ''));
        if (empty($name)) {
            $json['error']['name'] = __('email.error_name');
        }

        $content = trim((string) $request->input('content', ''));
        if (empty($content)) {
            $json['error']['content'] = __('email.error_content');
        }

        if (!empty($json['error'])) {
            $json['status']  = 'error';
            $json['message'] = __('email.error_warning');
            return response()->json($json);
        }

        $userId = auth()->id() ?? session('user.user_id') ?? 1;
        $cleanContent = HtmlSanitizer::clean($content);

        if (empty($request->input('primary_key'))) {
            $template = Email::create([
                'template_name' => $name,
                'content'       => $cleanContent,
                'user_id'       => $userId,
            ]);

            ActivityLog::record('create', 'email_template', 'Menambahkan templat surel baru "' . $name . '"', [
                'id' => $template->template_id,
            ]);

            $primaryKey = Crypt::encryptString((string) $template->template_id);
        } else {
            try {
                $id = (int) Crypt::decryptString($request->input('primary_key'));
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'ID templat tidak valid.'], 400);
            }

            Email::where('template_id', $id)->update([
                'template_name' => $name,
                'content'       => $cleanContent,
                'user_id'       => $userId,
            ]);

            ActivityLog::record('update', 'email_template', 'Memperbarui templat surel "' . $name . '"', [
                'id' => $id,
            ]);

            $primaryKey = Crypt::encryptString((string) $id);
        }

        return response()->json([
            'status'      => 'success',
            'message'     => __('email.text_success'),
            'primary_key' => $primaryKey,
            'metrics'     => $this->calculateMetrics(),
        ]);
    }

    public function submit(Request $request): JsonResponse
    {
        $json = [];

        $templateId = $request->input('template_id');
        $customers  = $request->input('customer_id');

        if (empty($templateId)) {
            $json['error']['template'] = __('email.error_template');
        }

        if (empty($customers) || !is_array($customers)) {
            $json['error']['customer'] = __('email.error_customer');
        }

        if (!empty($json['error'])) {
            return response()->json([
                'status'  => 'error',
                'message' => __('email.error_warning'),
                'error'   => $json['error'],
            ], 422);
        }

        // Support encrypted or numeric template ID
        $actualTemplateId = null;
        if (is_numeric($templateId)) {
            $actualTemplateId = (int) $templateId;
        } else {
            try {
                $actualTemplateId = (int) Crypt::decryptString($templateId);
            } catch (\Throwable $e) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'ID templat surel tidak valid.',
                ], 400);
            }
        }

        $template = DB::table('mail_template')
            ->where('template_id', $actualTemplateId)
            ->first();

        if (!$template) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Template email tidak ditemukan.',
            ], 404);
        }

        // Parse customer IDs (support numeric or encrypted)
        $parsedCustomerIds = [];
        foreach ($customers as $c) {
            if (is_numeric($c)) {
                $parsedCustomerIds[] = (int) $c;
            } else {
                try {
                    $parsedCustomerIds[] = (int) Crypt::decryptString($c);
                } catch (\Throwable $e) {
                    continue;
                }
            }
        }

        $customerList = DB::table('customers')
            ->whereIn('customer_id', $parsedCustomerIds)
            ->where('status', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        if ($customerList->isEmpty()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tidak ada pelanggan aktif dengan alamat email valid yang dipilih.',
            ], 422);
        }

        $appName = DB::table('configs')->where('code', 'config_title')->value('value') ?? config('app.name', 'SalimApps');
        $todayDate = date('d M Y');

        try {
            foreach ($customerList as $customer) {
                $content = str_replace(
                    ['{customer_name}', '{email}', '{app_name}', '{date}'],
                    [$customer->customer_name, $customer->email, $appName, $todayDate],
                    $template->content
                );

                Mail::to($customer->email)->queue(new BroadcastMail($template->template_name, $content));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Broadcast error: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengirim email: ' . $e->getMessage(),
            ], 500);
        }

        ActivityLog::record('broadcast', 'email', 'Mengirim siaran email "' . $template->template_name . '" ke ' . count($customerList) . ' pelanggan', [
            'template_id' => $template->template_id,
            'sent_count'  => count($customerList),
        ]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Broadcast berhasil dikirim ke ' . count($customerList) . ' customer',
            'sent_count' => count($customerList),
        ]);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected');
        if (empty($selected) || !is_array($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('email.error_selected'),
            ], 400);
        }

        $deletedIds = [];
        foreach ($selected as $val) {
            if (is_numeric($val)) {
                $deletedIds[] = (int) $val;
            } else {
                try {
                    $deletedIds[] = (int) Crypt::decryptString($val);
                } catch (\Throwable $e) {
                    continue;
                }
            }
        }

        if (!empty($deletedIds)) {
            Email::whereIn('template_id', $deletedIds)->delete();
            ActivityLog::record('delete', 'email_template', 'Menghapus templat surel ID: ' . implode(', ', $deletedIds));
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('email.text_deleted'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function preview($id): JsonResponse
    {
        $templateId = null;
        if (is_numeric($id)) {
            $templateId = (int) $id;
        } else {
            try {
                $templateId = (int) Crypt::decryptString($id);
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'ID templat tidak valid'], 400);
            }
        }

        $template = Email::find($templateId);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Templat tidak ditemukan'], 404);
        }

        $appName = DB::table('configs')->where('code', 'config_title')->value('value') ?? config('app.name', 'SalimApps');
        $renderedHtml = str_replace(
            ['{customer_name}', '{email}', '{app_name}', '{date}'],
            ['Budi Santoso', 'budisantoso@example.com', $appName, date('d M Y')],
            $template->content
        );

        return response()->json([
            'status'        => 'success',
            'template_name' => $template->template_name,
            'rendered_html' => $renderedHtml,
            'raw_content'   => $template->content,
        ]);
    }

    public function getContent($id): JsonResponse
    {
        return $this->preview($id);
    }

    public function uploadImage(Request $request): JsonResponse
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

    public function getMetrics(): JsonResponse
    {
        $metrics = $this->calculateMetrics();

        return response()->json([
            'status'     => 'success',
            'metrics'    => $metrics,
            'total'      => $metrics['total'],
            'recipients' => $metrics['recipients'],
            'broadcasts' => $metrics['broadcasts'],
        ]);
    }

    private function calculateMetrics(): array
    {
        $totalTemplates = DB::table('mail_template')->count();
        $activeRecipients = DB::table('customers')
            ->where('status', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->count();
        $broadcastLogs = DB::table('activity_logs')
            ->where('module', 'email')
            ->where('action', 'broadcast')
            ->count();

        return [
            'total'      => $totalTemplates,
            'recipients' => $activeRecipients,
            'broadcasts' => $broadcastLogs,
        ];
    }
}
