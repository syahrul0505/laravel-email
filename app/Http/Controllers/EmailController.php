<?php

namespace App\Http\Controllers;

use App\Mail\MailSent;
use App\Models\Email;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;

class EmailController extends Controller
{
    public function index()
    {
        $data['email'] = Email::orderBy('created_at', 'desc')->paginate(15);
        return view('email.index', $data);
    }

    public function getData(Request $request)
    {
         if ($request->ajax()) {
            return DataTables::of(Email::query())
            ->addIndexColumn()
            ->make(true);
        }
    }

    public function create()
    {
        $data['users'] = User::orderBy('name','asc')->get();

        return view('email.create', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email'         => 'required|email',
            'subject'       => 'nullable|string|max:255',
            'message'       => 'required|string',
        ]);

        $mail = Email::create([
            'email'         => $data['email'],
            'subject'       => $data['subject'] ?? null,
            'message'       => $data['message'] ?? null,
            'is_sent'       => false,
        ]);

        try {
            // kirim email (synchronous untuk demo)
            Mail::to($data['email'])->send(new MailSent($data['subject'] ?? '(No subject)', $data['message']));

            // update status
            $mail->update(['is_sent' => true]);

            return redirect()->route('mails.index')->with('success','Email berhasil dikirim dan disimpan di Outbox.');
        } catch (\Exception $e) {
            // tetap simpan, beri tahu error
            return back()->withInput()->with('error','Gagal mengirim email: '.$e->getMessage());
        }
    }

}
