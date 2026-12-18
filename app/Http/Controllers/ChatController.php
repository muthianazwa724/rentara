<?php

namespace App\Http\Controllers;

use App\Models\CsFaq;
use App\Models\Item;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $admin = User::where('role', 'admin')->first();

        $partnerIds = Message::where('is_cs', false)
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->get()
            ->map(fn($m) => $m->sender_id === $user->id ? $m->receiver_id : $m->sender_id)
            ->unique()
            ->values();

        if ($request->filled('user_id') && (int) $request->user_id !== $user->id) {
            $targetId = (int) $request->user_id;
            if (!$partnerIds->contains($targetId)) {
                $partnerIds->prepend($targetId);
            }
        }

        $partners = User::whereIn('id', $partnerIds)->get();

        $tab = $request->get('tab', 'user');
        $activePartner = null;
        $activeItem = $request->filled('item_id') ? Item::find($request->item_id) : null;
        $messages = collect();
        $isHumanSessionActive = false;
        $faqs = $user->role === 'admin' ? CsFaq::latest()->get() : collect();

        if ($tab === 'cs') {
            if ($user->role === 'admin') {
                $csUserIds = Message::where('is_cs', true)
                    ->get()
                    ->map(fn($m) => $m->sender_id === $user->id ? $m->receiver_id : $m->sender_id)
                    ->unique()
                    ->values();

                $partners = User::whereIn('id', $csUserIds)->get();
                $selectedUserId = $request->get('user_id');
                $activePartner = $selectedUserId ? User::where('id', $selectedUserId)->where('role', '!=', 'admin')->first() : null;

                if ($activePartner) {
                    $messages = Message::with(['sender', 'item'])
                        ->where('is_cs', true)
                        ->where(function ($q) use ($user, $activePartner) {
                            $q->where(fn($sub) => $sub->where('sender_id', $user->id)->where('receiver_id', $activePartner->id))
                              ->orWhere(fn($sub) => $sub->where('sender_id', $activePartner->id)->where('receiver_id', $user->id));
                        })
                        ->orderBy('created_at')
                        ->get();

                    $isHumanSessionActive = $this->isHandledByHumanAdmin($activePartner, $user);
                }
            } else {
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

                    $isHumanSessionActive = $this->isHandledByHumanAdmin($user, $admin);
                }
            }
        } elseif ($tab === 'knowledge') {
            abort_unless($user->role === 'admin', 403, 'Hanya Admin yang dapat mengakses Knowledge Base.');
        } else {
            $selectedUserId = (int) $request->get('user_id');
            if ($selectedUserId && $selectedUserId !== $user->id) {
                $activePartner = User::find($selectedUserId);
            }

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

        return view('chat.index', compact(
            'tab',
            'partners',
            'activePartner',
            'activeItem',
            'messages',
            'isHumanSessionActive',
            'faqs'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isCs = (bool) $request->is_cs;

        // Aksi khusus: Akhiri Sesi CS Manusia
        if ($isCs && $request->input('action') === 'end_human_session') {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
            ]);

            if ($user->role === 'admin') {
                $admin = $user;
                $targetUser = User::where('id', $request->receiver_id)->where('role', '!=', 'admin')->firstOrFail();
                $redirectUserId = $targetUser->id;
            } else {
                $admin = User::where('role', 'admin')->firstOrFail();
                $targetUser = $user;
                $redirectUserId = $admin->id;
            }

            $endedBy = $user->role === 'admin' ? 'Admin CS' : "Kak {$user->name}";

            Message::create([
                'sender_id' => $admin->id,
                'receiver_id' => $targetUser->id,
                'item_id' => null,
                'is_cs' => true,
                'message' => "🤖 Asisten AI Rentara: Sesi bantuan langsung dengan Admin CS telah **diakhiri** oleh {$endedBy} ✅.\n\nRiwayat obrolan sebelumnya tetap tersimpan aman. Sekarang Asisten AI aktif kembali—silakan tanyakan hal lain atau klik **Hubungkan ke CS Manusia** kapan saja jika butuh admin lagi! 😊",
            ]);

            return redirect()->route('chat.index', [
                'tab' => 'cs',
                'user_id' => $redirectUserId,
            ]);
        }

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'item_id' => 'nullable|exists:items,id',
            'is_cs' => 'nullable|boolean',
        ]);

        // Validasi otorisasi penerima pesan agar tidak dapat dimanipulasi dari sisi client
        if ($isCs) {
            if ($user->role === 'admin') {
                $receiver = User::where('id', $request->receiver_id)->where('role', '!=', 'admin')->firstOrFail();
            } else {
                $receiver = User::where('role', 'admin')->firstOrFail();
            }
        } else {
            if ((int) $request->receiver_id === $user->id) {
                abort(403, 'Tidak dapat mengirim pesan ke diri sendiri.');
            }
            $receiver = User::findOrFail($request->receiver_id);
        }

        // 1. Simpan pesan pengirim
        Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'item_id' => $isCs ? null : $request->item_id,
            'is_cs' => $isCs,
            'message' => $request->message,
        ]);

        // 2. Jika ini chat ke CS dan pengirimnya bukan admin
        if ($isCs && $user->role !== 'admin') {
            $admin = $receiver;
            $lowerMsg = mb_strtolower(trim($request->message));

            if (str_contains($lowerMsg, 'aktifkan ai') || str_contains($lowerMsg, 'kembali ke ai')) {
                Message::create([
                    'sender_id' => $admin->id,
                    'receiver_id' => $user->id,
                    'item_id' => null,
                    'is_cs' => true,
                    'message' => "🤖 Asisten AI Rentara: Siap Kak {$user->name}! Sesi admin telah selesai dan Asisten AI sudah aktif kembali. Silakan tanyakan apa saja seputar layanan Rentara ya 😊",
                ]);
            } elseif (!$this->isHandledByHumanAdmin($user, $admin)) {
                $aiReply = $this->generateAiCsReply($user, $admin, $request->message);

                if ($aiReply) {
                    Message::create([
                        'sender_id' => $admin->id,
                        'receiver_id' => $user->id,
                        'item_id' => null,
                        'is_cs' => true,
                        'message' => $aiReply,
                    ]);
                }
            }
        }

        return redirect()->route('chat.index', [
            'tab' => $isCs ? 'cs' : 'user',
            'user_id' => $receiver->id,
        ]);
    }

    public function storeFaq(Request $request)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $request->validate([
            'category' => 'required|string|max:100',
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:3000',
            'keywords' => 'nullable|string|max:255',
        ]);

        CsFaq::create($data);

        return redirect()->route('chat.index', ['tab' => 'knowledge'])
            ->with('success', 'Data Knowledge Base AI berhasil ditambahkan!');
    }

    public function updateFaq(Request $request, CsFaq $faq)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $request->validate([
            'category' => 'required|string|max:100',
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:3000',
            'keywords' => 'nullable|string|max:255',
        ]);

        $faq->update($data);

        return redirect()->route('chat.index', ['tab' => 'knowledge'])
            ->with('success', 'Data Knowledge Base AI berhasil diperbarui!');
    }

    public function destroyFaq(CsFaq $faq)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $faq->delete();

        return redirect()->route('chat.index', ['tab' => 'knowledge'])
            ->with('success', 'Data Knowledge Base AI berhasil dihapus!');
    }

    /**
     * Cek apakah sesi chat CS ini sedang dalam mode penanganan Admin CS Manusia.
     */
    private function isHandledByHumanAdmin(User $user, User $admin): bool
    {
        $lastAdminReply = Message::where('is_cs', true)
            ->where('sender_id', $admin->id)
            ->where('receiver_id', $user->id)
            ->orderByDesc('id')
            ->first();

        if (!$lastAdminReply) {
            return false;
        }

        $text = $lastAdminReply->message;

        if (str_contains($text, 'telah **diakhiri**')) {
            return false;
        }

        if (!str_starts_with($text, '🤖 Asisten AI Rentara:')) {
            return true;
        }

        if (str_contains($text, 'Admin CS Manusia')) {
            return true;
        }

        return false;
    }

    private function getAvailableFreeModels(): array
    {
        return Cache::remember('openrouter_non_reasoning_free_models_v2', 3600, function () {
            try {
                $res = Http::timeout(10)
                    ->get('https://openrouter.ai/api/v1/models');

                if ($res->successful()) {
                    $models = collect($res->json('data', []))
                        ->pluck('id')
                        ->filter(function ($id) {
                            if (!is_string($id) || !str_ends_with($id, ':free') || $id === 'openrouter/free') {
                                return false;
                            }
                            $lower = strtolower($id);
                            return !str_contains($lower, 'r1') && !str_contains($lower, 'thinking') && !str_contains($lower, 'qwq');
                        })
                        ->values()
                        ->all();

                    if (!empty($models)) {
                        return $models;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal mengambil daftar model gratis OpenRouter: ' . $e->getMessage());
            }

            return ['openrouter/free'];
        });
    }

    private function getKnowledgeBaseContext(): string
    {
        $faqs = CsFaq::all();

        if ($faqs->isEmpty()) {
            return "Belum ada data FAQ di database.";
        }

        return $faqs->map(function ($faq, $index) {
            $num = $index + 1;
            return "FAQ #{$num} [{$faq->category}]\nPertanyaan: {$faq->question}\nJawaban Resmi: {$faq->answer}";
        })->implode("\n\n---\n\n");
    }

    private function generateAiCsReply(User $user, User $admin, string $latestMessage): ?string
    {
        $lowerMsg = mb_strtolower($latestMessage);

        $humanKeywords = [
            'cs manusia', 'admin manusia', 'bicara dengan admin', 'hubungkan ke admin',
            'orang asli', 'bukan bot', 'komplain', 'penipuan', 'barang rusak',
            'salah transfer', 'refund', 'pengembalian dana', 'akun diblokir'
        ];

        foreach ($humanKeywords as $keyword) {
            if (str_contains($lowerMsg, $keyword)) {
                return "🤖 Asisten AI Rentara: Baik Kak {$user->name}, pesan Kakak sudah saya tandai untuk ditangani langsung oleh **Admin CS Manusia** 🔔.\n\nMohon tunggu sebentar ya, Admin Rentara akan segera membalas langsung di ruang chat ini! (Klik **Akhiri Sesi** di atas jika konsultasi sudah selesai).";
            }
        }

        $apiKey = trim((string) config('services.openrouter.api_key'));

        if (empty($apiKey)) {
            return "🤖 Asisten AI Rentara: Halo Kak {$user->name}! Pesan Kakak sudah masuk ke antrean **Admin CS Rentara**. Admin kami akan segera membalas langsung di sini ya 🙏";
        }

        $knowledgeBase = $this->getKnowledgeBaseContext();

        $recentHistory = Message::where('is_cs', true)
            ->where(function ($q) use ($user, $admin) {
                $q->where(fn($sub) => $sub->where('sender_id', $user->id)->where('receiver_id', $admin->id))
                  ->orWhere(fn($sub) => $sub->where('sender_id', $admin->id)->where('receiver_id', $user->id));
            })
            ->orderByDesc('id')
            ->take(4)
            ->get()
            ->reverse();

        $systemPrompt = <<<PROMPT
Kamu adalah Asisten Virtual Customer Service (AI) resmi untuk platform penyewaan barang **Rentara**.
Kamu sedang melayani pengguna bernama: {$user->name} (Status verifikasi KTP saat ini: {$user->ktp_status}).

=== DATABASE PENGETAHUAN RESMI RENTARA (WAJIB JADI ACUAN UTAMA) ===
{$knowledgeBase}
===================================================================

ATURAN MENJAWAB (WAJIB DIIKUTI):
1. Jika user hanya menyapa (seperti "halo", "hai", "pagi", "permisi"), balas sapaan dengan ramah dan tawarkan bantuan seputar layanan Rentara.
2. Untuk pertanyaan seputar layanan Rentara, jawab HANYA berdasarkan "DATABASE PENGETAHUAN RESMI RENTARA" di atas secara lengkap, jelas, terstruktur (gunakan poin angka/bullet jika ada langkah-langkah), dan ramah (panggil "Kak").
3. JANGAN mengarang aturan, nominal, atau fitur di luar database di atas.
4. ESKALASI KE CS MANUSIA: Jika pertanyaan user tidak tercakup di dalam database di atas, atau menyangkut pengecekan transaksi spesifik, kendala akun, sengketa/kerusakan barang, atau pembatalan/refund, jawab persis seperti ini:
"Maaf Kak, informasi untuk pertanyaan tersebut belum tersedia di panduan otomatis kami atau memerlukan pengecekan langsung oleh tim. Saya sudah meneruskan pesan Kakak ke **Admin CS Manusia** 🔔—mohon ditunggu, Admin akan segera membalas langsung di chat ini!"
PROMPT;

        $conversation = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($recentHistory as $msg) {
            if (str_contains($msg->message, 'asisten AI sedang sibuk')) {
                continue;
            }
            $conversation[] = [
                'role' => $msg->sender_id === $user->id ? 'user' : 'assistant',
                'content' => $msg->message,
            ];
        }

        $activeFreeModels = array_slice($this->getAvailableFreeModels(), 0, 5);
        $modelsToTry = array_values(array_unique(array_merge($activeFreeModels, ['openrouter/free'])));

        foreach ($modelsToTry as $model) {
            try {
                $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $apiKey,
                        'HTTP-Referer' => config('app.url', 'http://127.0.0.1:8000'),
                        'X-Title' => 'Rentara Customer Service',
                        'Content-Type' => 'application/json',
                    ])
                    ->timeout(25)
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => $model,
                        'messages' => $conversation,
                        'temperature' => 0.2,
                        'max_tokens' => 1500,
                    ]);

                if ($response->successful()) {
                    $rawBody = trim($response->body());
                    $decoded = json_decode($rawBody, true);
                    $content = trim((string) ($decoded['choices'][0]['message']['content'] ?? ''));

                    if ($content !== '' && mb_strlen($content) >= 15) {
                        return "🤖 Asisten AI Rentara:\n" . $content;
                    }
                }
            } catch (\Throwable $e) {
                Log::error("OpenRouter CS Exception ({$model}): " . $e->getMessage());
            }
        }

        return "🤖 Asisten AI Rentara: Maaf Kak {$user->name}, asisten AI sedang sibuk sehingga pesan Kakak langsung saya teruskan ke **Admin CS Manusia** 🔔. Mohon tunggu sebentar, Admin kami akan segera membalas di sini ya!";
    }
}