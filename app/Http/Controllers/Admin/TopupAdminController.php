<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BalanceTopup;
use App\Models\User;

class TopupAdminController extends Controller
{
    public function index()
    {
        $topups = BalanceTopup::with('user')->latest()->get();
        return view('admin.topups.index', compact('topups'));
    }

  public function approve($id)
    {
        $topup = BalanceTopup::findOrFail($id);
    
        if ($topup->status !== 'pending') return back();
    
        logger("User ID: {$topup->user_id}");
        logger("Topup Amount: {$topup->amount}");
    
        $user = $topup->user;
    
        if ($user) {
            logger("User Before Balance: {$user->balance}");
    
            $user->increment('balance', $topup->amount);
    
            logger("User After Balance: " . $user->fresh()->balance);
        }
    
        $topup->status = 'approved';
        $topup->save();
    
        return back()->with('success', 'Topup disetujui.');
    }

    public function reject($id)
    {
        $topup = BalanceTopup::findOrFail($id);
        if ($topup->status !== 'pending') return back();

        $topup->status = 'rejected';
        $topup->save();

        return back()->with('warning', 'Topup ditolak.');
    }
}
