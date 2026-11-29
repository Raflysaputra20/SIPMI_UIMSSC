<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * Tampilkan daftar pesan masuk / helpdesk.
     */
    public function index(Request $request): View
    {
        $query = ContactMessage::query()->latest();

        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'unread') {
                $query->where('is_read', false);
            } elseif ($filter === 'read') {
                $query->where('is_read', true);
            } elseif ($filter === 'unreplied') {
                $query->where('is_replied', false);
            } elseif ($filter === 'replied') {
                $query->where('is_replied', true);
            }
        } elseif ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'unread') {
                $query->where('is_read', false);
            } elseif ($status === 'unreplied') {
                $query->where('is_replied', false);
            } elseif ($status === 'replied') {
                $query->where('is_replied', true);
            }
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('sender_email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(15)->withQueryString();
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    /**
     * Tampilkan detail pesan dan otomatis tandai telah dibaca.
     */
    public function show(int $id): View
    {
        $message = ContactMessage::findOrFail($id);

        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Balas pesan tamu (helpdesk) dan catat timestamp balasan.
     */
    public function reply(Request $request, int $id): RedirectResponse
    {
        $message = ContactMessage::findOrFail($id);

        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'max:5000'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $replyBody = $validated['reply_message'];

        // Opsional: kirim email jika divalidasi dan SMTP aktif
        if ($request->boolean('send_email') && filter_var($message->sender_email ?? $message->email, FILTER_VALIDATE_EMAIL)) {
            try {
                $targetEmail = $message->sender_email ?? $message->email;
                $targetName = $message->sender_name ?? $message->name;
                $subject = 'Re: ' . ($message->subject ?? 'Pusat Layanan Mahasiswa Internasional UINSSC');

                Mail::raw($replyBody, function ($mail) use ($targetEmail, $targetName, $subject) {
                    $mail->to($targetEmail, $targetName)
                        ->subject($subject);
                });
            } catch (\Throwable $e) {
                // Log warning or silently handle if SMTP not configured in local environment
            }
        }

        $message->update([
            'is_read' => true,
            'is_replied' => true,
            'replied_at' => now(),
            'admin_note' => $replyBody,
        ]);

        return back()->with('success', 'Balasan berhasil dicatat dan status pesan telah diubah menjadi Replied.');
    }

    /**
     * Update status baca/balas atau catatan admin.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $message = ContactMessage::findOrFail($id);

        $validated = $request->validate([
            'is_read' => ['nullable', 'boolean'],
            'is_replied' => ['nullable', 'boolean'],
            'admin_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $data = [];
        if ($request->has('is_read')) {
            $data['is_read'] = $request->boolean('is_read');
        }
        if ($request->has('is_replied')) {
            $data['is_replied'] = $request->boolean('is_replied');
            if ($data['is_replied'] && ! $message->replied_at) {
                $data['replied_at'] = now();
            }
        }
        if ($request->has('admin_note')) {
            $data['admin_note'] = $validated['admin_note'];
        }

        $message->update($data);

        return back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    /**
     * Hapus pesan dari helpdesk.
     */
    public function destroy(int $id): RedirectResponse
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan tamu berhasil dihapus.');
    }
}

