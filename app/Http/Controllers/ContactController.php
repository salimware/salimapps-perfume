<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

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

        return view('backend.contact.index', [
            'title'       => __('contact.text_contact'),
            'subtitle'    => __('contact.text_contact_list'),
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public function getContacts(Request $request)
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

            return [
                'contact_id' => $item->contact_id,
                'date'       => date('d-m-Y H:i', strtotime($item->created_at)),
                'name'       => e($item->name),
                'email'      => e($item->email),
                'phone'      => e($item->phone ?? '-'),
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

    public function detail(Request $request)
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

        return response()->json([
            'status'     => 'success',
            'contact'    => [
                'contact_id' => $contact->contact_id,
                'name'       => $contact->name,
                'email'      => $contact->email,
                'phone'      => $contact->phone ?: '-',
                'subject'    => $contact->subject,
                'message'    => nl2br(e($contact->message)),
                'date'       => $contact->created_at->format('d-m-Y H:i:s'),
                'status'     => $contact->status,
                'ip_address' => $contact->ip_address,
                'reply_url'  => 'mailto:' . $contact->email . '?subject=' . rawurlencode('Re: ' . $contact->subject),
            ],
        ]);
    }

    public function updateStatus(Request $request)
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
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
    }

    public function delete(Request $request)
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
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $count = Contact::where('status', 0)->update(['status' => 1]);

        if ($count > 0) {
            ActivityLog::record('status_change', 'contact', 'Menandai semua (' . $count . ') pesan kontak sebagai sudah dibaca.');
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('contact.text_marked_all_read'),
            'count'   => $count,
        ]);
    }
}

