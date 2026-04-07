<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getMessages()
    {
        $userId = Auth::guard('pengguna')->id() ?? Auth::id();

        $messages = Chat::where('pengirim_id', $userId)
            ->orWhere('penerima_id', $userId)
            ->with(['pengirim:id_pengguna,nama,role'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string'
        ]);

        $userId = Auth::guard('pengguna')->id() ?? Auth::id();

        $admin = \App\Models\Pengguna::where('role', 'admin')->first();
        if (!$admin) {
            return response()->json(['error' => 'Admin tidak ditemukan'], 404);
        }

        $chat = Chat::create([
            'pengirim_id' => $userId,
            'penerima_id' => $admin->id_pengguna,
            'pesan' => $request->pesan,
        ]);

        return response()->json($chat->load('pengirim:id_pengguna,nama,role'));
    }

    // --- AREA ADMIN ---

    public function adminIndex()
    {
        $adminId = Auth::guard('pengguna')->id() ?? Auth::id();

        // Ambil data pelanggan yang pernah chat
        $userIds = Chat::select('pengirim_id', 'penerima_id')
            ->where('penerima_id', $adminId)
            ->orWhere('pengirim_id', $adminId)
            ->get()
            ->flatMap(function ($chat) {
                return [$chat->pengirim_id, $chat->penerima_id];
            })
            ->unique()
            ->reject(function ($id) use ($adminId) {
                return $id == $adminId;
            });

        $pelanggans = Pengguna::whereIn('id_pengguna', $userIds)->get();

        return view('admin.chat.index', compact('pelanggans'));
    }

    public function adminGetMessages($userId)
    {
        $adminId = Auth::guard('pengguna')->id() ?? Auth::id();

        $messages = Chat::where(function ($query) use ($adminId, $userId) {
            $query->where('pengirim_id', $adminId)
                ->where('penerima_id', $userId);
        })
            ->orWhere(function ($query) use ($adminId, $userId) {
                $query->where('pengirim_id', $userId)
                    ->where('penerima_id', $adminId);
            })
            ->with(['pengirim:id_pengguna,nama,role'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function adminSendMessage(Request $request, $userId)
    {
        $request->validate([
            'pesan' => 'required|string'
        ]);

        $adminId = Auth::guard('pengguna')->id() ?? Auth::id();

        $chat = Chat::create([
            'pengirim_id' => $adminId,
            'penerima_id' => $userId,
            'pesan' => $request->pesan,
        ]);

        return response()->json($chat->load('pengirim:id_pengguna,nama,role'));
    }
}
