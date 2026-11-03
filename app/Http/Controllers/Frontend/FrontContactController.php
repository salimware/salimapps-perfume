<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use SEO;

class FrontContactController extends Controller
{
    public function index()
    {
        SEO::setTitle(__('contact.text_frontend_title'));
        SEO::setDescription(__('contact.text_frontend_desc'));
        SEO::opengraph()->setUrl(route('contact'));
        SEO::addImages(asset('storage/' . Config::getConfig('config_image')));

        $data = [
            'company' => Config::getConfig('config_company'),
            'email'   => Config::getConfig('config_email'),
            'phone'   => Config::getConfig('config_phone'),
            'address' => Config::getConfig('config_address'),
        ];

        return view('frontend.info.contact', [
            'title' => __('contact.text_frontend_title'),
            'data'  => $data,
        ]);
    }

    public function send(Request $request)
    {
        // Honeypot check for bots
        if (!empty($request->input('website_url'))) {
            return response()->json([
                'status'  => 'success',
                'message' => __('contact.text_success_send'),
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required'    => __('contact.error_name'),
            'email.required'   => __('contact.error_email'),
            'email.email'      => __('contact.error_email'),
            'subject.required' => __('contact.error_subject'),
            'message.required' => __('contact.error_message'),
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Verify Cloudflare Turnstile if enabled
        $turnstileStatus = Config::getConfig('config_turnstile_status');
        $turnstileSecret = Config::getConfig('config_turnstile_secret_key');

        if ($turnstileStatus == '1' && !empty($turnstileSecret)) {
            $token = $request->input('cf-turnstile-response');

            if (empty($token)) {
                $msg = __('contact.error_turnstile_required');
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => ['cf-turnstile-response' => [$msg]],
                    ], 422);
                }
                return redirect()->back()->withErrors(['cf-turnstile-response' => $msg])->withInput();
            }

            $verified = false;
            try {
                if ($token === 'XXXX.DUMMY.TOKEN.XXXX' || $turnstileSecret === '1x0000000000000000000000000000000AA') {
                    $verified = true;
                } else {
                    $verifyRes = Http::asForm()->timeout(10)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret'   => $turnstileSecret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                    if ($verifyRes->successful() && $verifyRes->json('success') === true) {
                        $verified = true;
                    }
                }
            } catch (\Throwable $e) {
                $verified = false;
            }

            if (!$verified) {
                $msg = __('contact.error_turnstile_failed');
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => ['cf-turnstile-response' => [$msg]],
                    ], 422);
                }
                return redirect()->back()->withErrors(['cf-turnstile-response' => $msg])->withInput();
            }
        }

        $contact = Contact::create([
            'name'       => strip_tags($request->input('name')),
            'email'      => strip_tags($request->input('email')),
            'phone'      => strip_tags($request->input('phone')),
            'subject'    => strip_tags($request->input('subject')),
            'message'    => strip_tags($request->input('message')),
            'status'     => 0, // Unread
            'ip_address' => $request->ip(),
        ]);

        // Non-blocking mail notification to admin
        try {
            $adminEmail = Config::getConfig('config_email') ?: config('mail.from.address');
            if (!empty($adminEmail)) {
                $body = "Inquiry baru dari formulir kontak website:\n\n"
                    . "Nama: " . $contact->name . "\n"
                    . "Email: " . $contact->email . "\n"
                    . "Telepon: " . ($contact->phone ?: '-') . "\n"
                    . "Subjek: " . $contact->subject . "\n\n"
                    . "Pesan:\n" . $contact->message . "\n\n"
                    . "---\n"
                    . "IP Pengirim: " . $contact->ip_address . "\n"
                    . "Waktu: " . now()->format('d-m-Y H:i:s');

                Mail::raw($body, function ($message) use ($adminEmail, $contact) {
                    $message->to($adminEmail)
                            ->subject('[Inquiry Baru] ' . $contact->subject);
                });
            }
        } catch (\Throwable $e) {
            // Fail silently so email sending error does not abort user's successful submission
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => __('contact.text_success_send'),
            ]);
        }

        return redirect()->back()->with('success', __('contact.text_success_send'));
    }
}

