<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'     => __('contact.text_home'),
                'href'     => route('dashboard.index'),
                'icon'     => 'fa-home',
                'sparator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>',
            ],
            [
                'text'     => __('contact.text_contact'),
                'icon'     => '',
                'href'     => route('contacts'),
            ],
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.contact.index', [
            'title'       => __('contact.text_contact'),
            'subtitle'    => __('contact.text_contact_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
        ]);
    }

    public function getContacts(Request $request): JsonResponse
    {
        $params = [
            'filter_status'    => $request->input('filter_status'),
            'search'           => $request->input('search.value'),
            'start'            => $request->input('start'),
            'length'           => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection'   => $request->input('order.0.dir'),
        ];

        $result = Contact::getDataTable($params);

        $formattedData = $result['data']->map(function ($item) {
            $statusLabels = [
                0 => '<span class="badge badge-warning text-dark"><i class="fa fa-envelope"></i> ' . __('contact.text_status_unread') . '</span>',
                1 => '<span class="badge badge-info"><i class="fa fa-envelope-open"></i> ' . __('contact.text_status_read') . '</span>',
                2 => '<span class="badge badge-success"><i class="fa fa-reply"></i> ' . __('contact.text_status_replied') . '</span>',
            ];

            $rawPhone = $item->phone ?? '';
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
            }
            $waUrl = !empty($cleanPhone) ? 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode('Halo ' . $item->name . ', terima kasih telah menghubungi kami mengenai: ' . $item->subject) : null;

            return [
                'contact_id' => $item->contact_id,
                'date'       => date('d-m-Y H:i', strtotime($item->created_at)),
                'name'       => e($item->name),
                'email'      => e($item->email),
                'phone'      => e($item->phone ?? '-'),
                'clean_phone'=> $cleanPhone,
                'wa_url'     => $waUrl,
                'subject'    => e($item->subject),
                'status_raw' => $item->status,
                'status'     => $statusLabels[$item->status] ?? $statusLabels[0],
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['total_filtered'],
            'data'            => $formattedData,
        ]);
    }

    public function detail(Request $request): JsonResponse
    {
        $id = $request->input('contact_id');
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json(['status' => 'error', 'message' => 'Pesan tidak ditemukan'], 404);
        }

        // Auto mark as read if it was unread
        if ($contact->status === 0) {
            $contact->status = 1;
            $contact->save();
        }

        $rawPhone = $contact->phone ?? '';
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $waText = sprintf(
            "Halo %s, terima kasih telah menghubungi kami mengenai pesan Anda:\n\"%s\"",
            $contact->name,
            $contact->subject
        );
        $waUrl = !empty($cleanPhone) ? 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode($waText) : null;

        return response()->json([
            'status'     => 'success',
            'contact'    => [
                'contact_id' => $contact->contact_id,
                'name'       => $contact->name,
                'email'      => $contact->email,
                'phone'      => $contact->phone ?: '-',
                'clean_phone'=> $cleanPhone,
                'wa_url'     => $waUrl,
                'subject'    => $contact->subject,
                'message'    => nl2br(e($contact->message)),
                'date'       => $contact->created_at->format('d-m-Y H:i:s'),
                'status'     => $contact->status,
                'ip_address' => $contact->ip_address,
                'reply_url'  => 'mailto:' . $contact->email . '?subject=' . rawurlencode('Re: ' . $contact->subject),
            ],
            'metrics'    => $this->calculateMetrics(),
        ]);
    }

    public function updateStatus(Request $request): JsonResponse
    {
        $id = $request->input('contact_id');
        $status = (int) $request->input('status');

        $contact = Contact::find($id);
        if ($contact) {
            $contact->status = $status;
            $contact->save();

            ActivityLog::record('status_change', 'contact', 'Mengubah status pesan kontak ID ' . $id . ' (' . $contact->name . ') menjadi status ' . $status);

            return response()->json([
                'status'  => 'success',
                'message' => __('contact.text_success_status'),
                'metrics' => $this->calculateMetrics(),
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = (array) $request->input('selected', []);

        if (empty($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('page.error_selected'),
            ], 400);
        }

        Contact::whereIn('contact_id', $selected)->delete();

        ActivityLog::record('delete', 'contact', 'Menghapus pesan kontak ID: ' . implode(', ', $selected));

        return response()->json([
            'status'  => 'success',
            'message' => __('contact.text_deleted'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $count = Contact::where('status', 0)->update(['status' => 1]);

        if ($count > 0) {
            ActivityLog::record('status_change', 'contact', 'Menandai semua (' . $count . ') pesan kontak sebagai sudah dibaca.');
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('contact.text_marked_all_read'),
            'count'   => $count,
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        return response()->json($this->calculateMetrics());
    }

    public function export(Request $request): StreamedResponse
    {
        $status = $request->input('filter_status');
        $query = Contact::query()->orderBy('contact_id', 'desc');

        if ($status !== null && $status !== '') {
            $query->where('status', (int) $status);
        }

        $contacts = $query->get();

        $statusLabels = [
            0 => __('contact.text_status_unread'),
            1 => __('contact.text_status_read'),
            2 => __('contact.text_status_replied'),
        ];

        $filename = 'kontak-masuk-' . date('Y-m-d-His') . '.csv';

        ActivityLog::record('export', 'contact', 'Mengekspor ' . $contacts->count() . ' pesan kontak ke format CSV.');

        return response()->streamDownload(function () use ($contacts, $statusLabels) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                __('contact.column_date'),
                __('contact.column_sender'),
                __('contact.column_email'),
                __('contact.column_phone'),
                __('contact.column_subject'),
                __('contact.entry_message'),
                __('contact.column_status'),
                'IP Address'
            ]);

            foreach ($contacts as $c) {
                fputcsv($handle, [
                    $c->contact_id,
                    $c->created_at ? $c->created_at->format('Y-m-d H:i:s') : '-',
                    $c->name,
                    $c->email,
                    $c->phone ?: '-',
                    $c->subject,
                    $c->message,
                    $statusLabels[$c->status] ?? $c->status,
                    $c->ip_address ?: '-'
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    private function calculateMetrics(): array
    {
        $total = Contact::count();
        $unread = Contact::where('status', 0)->count();
        $read = Contact::where('status', 1)->count();
        $replied = Contact::where('status', 2)->count();

        return [
            'total'   => $total,
            'unread'  => $unread,
            'read'    => $read,
            'replied' => $replied,
        ];
    }
}
