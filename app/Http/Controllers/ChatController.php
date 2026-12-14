<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $admin = User::where('role', 'admin')->first();

        // Ambil daftar pengguna yang pernah bertukar pesan P2P (non-CS) dengan user ini
        $partnerIds = Message::where('is_cs', false)
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->get()
            ->map(fn($m) => $m->sender_id === $user->id ? $m->receiver_id : $m->sender_id)
            ->unique()
            ->values();

        // Jika user klik "Chat Pemilik" dari halaman barang
        if ($request->filled('user_id') && (int) $request->user_id !== $user->id) {
            $targetId = (int) $request->user_id;
            if (!$partnerIds->contains($targetId)) {
                $partnerIds->prepend($targetId);
            }
        }

        $partners = User::whereIn('id', $partnerIds)->get();

        // Tentukan mode aktif: 'cs' atau 'user'
        $tab = $request->get('tab', 'user');
        $activePartner = null;
        $activeItem = $request->filled('item_id') ? Item::find($request->item_id) : null;
        $messages = collect();

        if ($tab === 'cs') {
            if ($user->role === 'admin') {
                // Admin melihat daftar user yang chat ke CS
                $csUserIds = Message::where('is_cs', true)
                    ->get()
                    ->map(fn($m) => $m->sender_id === $user->id ? $m->receiver_id : $m->sender_id)
                    ->unique()
                    ->values();

                $partners = User::whereIn('id', $csUserIds)->get();
                $selectedUserId = $request->get('user_id', $partners->first()?->id);
                $activePartner = $selectedUserId ? User::find($selectedUserId) : null;

                if ($activePartner) {
                    $messages = Message::with(['sender', 'item'])
                        ->where('is_cs', true)
                        ->where(function ($q) use ($user, $activePartner) {
                            $q->where(fn($sub) => $sub->where('sender_id', $user->id)->where('receiver_id', $activePartner->id))
                              ->orWhere(fn($sub) => $sub->where('sender_id', $activePartner->id)->where('receiver_id', $user->id));
                        })
                        ->orderBy('created_at')
                        ->get();
                }
            } else {
                // User biasa chat dengan Admin CS
                $activePartner = $admin;
                if ($admin) {
                    $messages = Message::with(['sender', 'item'])
                        ->where('is_cs', true)
                        ->where(function ($q) use ($user, $admin) {
                            $q->where(fn($sub) => $sub->where('sender_id', $user->id)->where('receiver_id', $admin->id))
                              ->orWhere(fn($sub) => $sub->where('sender_id', $admin->id)->where('receiver_id', $user->id));
                        })
                        ->orderBy('created_at')
                        ->get();
                }
            }
        } else {
            // Chat antar pengguna (penyewa <-> pemilik barang)
            $selectedUserId = $request->get('user_id', $partners->first()?->id);
            $activePartner = $selectedUserId ? User::find($selectedUserId) : null;

            if ($activePartner) {
                $messages = Message::with(['sender', 'item'])
                    ->where('is_cs', false)
                    ->where(function ($q) use ($user, $activePartner) {
                        $q->where(fn($sub) => $sub->where('sender_id', $user->id)->where('receiver_id', $activePartner->id))
                          ->orWhere(fn($sub) => $sub->where('sender_id', $activePartner->id)->where('receiver_id', $user->id));
                    })
                    ->orderBy('created_at')
                    ->get();
            }
        }

        return view('chat.index', compact('tab', 'partners', 'activePartner', 'activeItem', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'item_id' => 'nullable|exists:items,id',
            'is_cs' => 'nullable|boolean',
        ]);

        $isCs = (bool) $request->is_cs;

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'item_id' => $request->item_id,
            'is_cs' => $isCs,
            'message' => $request->message,
        ]);

        return redirect()->route('chat.index', [
            'tab' => $isCs ? 'cs' : 'user',
            'user_id' => $request->receiver_id,
        ]);
    }
}