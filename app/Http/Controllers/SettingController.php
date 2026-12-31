<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $notificationCount = Notification::count();
        $notification = Notification::latest()->limit(5)->get();

        confirmDelete('Reset Data', 'Apakah kamu yakin ingin menghapus semua data? Data yang telah dihapus tidak dapat dikembalikan!');
        return view('settings', compact([
            'notification',
            'notificationCount',
        ]), ['menu_type' => 'settings']);
    }

    public function nonactiveUser()
    {
        User::where('role', '!=', 'admin')->delete();

        return redirect()->back()->with('success', 'Semua data pengguna telah dihapus');
    }

    public function nonactiveClass()
    {
        Kelas::query()->delete();

        return redirect()->back()->with('success', 'Semua data kelas telah dihapus');
    }
}
