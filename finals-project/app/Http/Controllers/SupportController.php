<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SupportMessage;
use App\Notifications\SupportMessageNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class SupportController extends Controller
{
    public function qa()
    {
        return view('support.qa');
    }

    public function help()
    {
        return view('support.help');
    }

    public function contact()
    {
        return view('support.contact', ['type' => 'message']);
    }

    public function report()
    {
        return view('support.contact', ['type' => 'report']);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        SupportMessage::create([
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new SupportMessageNotification($data));
        }

        return back()->with('status', 'Thanks! Your message has been sent to our support team.');
    }
}
