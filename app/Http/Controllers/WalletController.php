<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    // 1. BALANS ARTIRMA (DEPOSIT)
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $wallet = Auth::user()->wallet;

        DB::transaction(function () use ($wallet, $request) {
            // Balansı artırırıq
            $wallet->increment('balance', $request->amount);

            // Tarixçəyə yazırıq
            Transaction::create([
                'sender_wallet_id' => $wallet->id,
                'receiver_wallet_id' => $wallet->id,
                'amount' => $request->amount,
                'type' => 'deposit',
                'description' => 'Hesabın onlayn balans artırılması',
            ]);
        });

        return redirect()->back()->with('success', $request->amount . ' AZN balansınıza uğurla əlavə edildi!');
    }

    // 2. BALANSDAN ÇIXARMA (WITHDRAW)
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $wallet = Auth::user()->wallet;

        // Kritik Yoxlanış: Balansda yetəri qədər pul var?
        if ($wallet->balance < $request->amount) {
            return redirect()->back()->with('error', 'Balansınızda kifayət qədər vəsait yoxdur!');
        }

        DB::transaction(function () use ($wallet, $request) {
            // Balansı azaldırıq
            $wallet->decrement('balance', $request->amount);

            // Tarixçəyə yazırıq
            Transaction::create([
                'sender_wallet_id' => $wallet->id,
                'receiver_wallet_id' => $wallet->id,
                'amount' => $request->amount,
                'type' => 'withdraw',
                'description' => 'Hesabdan nağdlaşdırma əməliyyatı',
            ]);
        });

        return redirect()->back()->with('success', $request->amount . ' AZN balansınızdan uğurla çıxarıldı!');
    }

    // 3. HESABDAN HESABA TRANSFER (P2P TRANSFER)
    public function transfer(Request $request)
    {
        $request->validate([
            'account_number' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        $senderWallet = Auth::user()->wallet;

        // Yoxlanış 1: Öz-özünə pul göndərməyə icazə vermə
        if ($senderWallet->account_number === $request->account_number) {
            return redirect()->back()->with('error', 'Öz hesabınıza köçürmə edə bilməzsiniz!');
        }

        // Yoxlanış 2: Alıcı hesab bazada mövcuddurmu?
        $receiverWallet = Wallet::where('account_number', $request->account_number)->first();
        if (!$receiverWallet) {
            return redirect()->back()->with('error', 'Daxil etdiyiniz hesab nömrəsi tapılmadı!');
        }

        // Yoxlanış 3: Göndərənin yetəri qədər pulu var?
        if ($senderWallet->balance < $request->amount) {
            return redirect()->back()->with('error', 'Balansınızda transfer üçün kifayət qədər vəsait yoxdur!');
        }

        // DATABASE TRANSACTION: Hər iki əməliyyat eyni anda icra olunmalıdır (Təhlükəsizlik Zəmanəti)
        DB::transaction(function () use ($senderWallet, $receiverWallet, $request) {
            // Göndərəndən çıxırıq
            $senderWallet->decrement('balance', $request->amount);
            // Alıcıya əlavə edirik
            $receiverWallet->increment('balance', $request->amount);

            // Transfer logunu tarixçəyə yazırıq
            Transaction::create([
                'sender_wallet_id' => $senderWallet->id,
                'receiver_wallet_id' => $receiverWallet->id,
                'amount' => $request->amount,
                'type' => 'transfer',
                'description' => "{$senderWallet->account_number} hesabından {$receiverWallet->account_number} hesabına köçürmə",
            ]);
        });

        return redirect()->back()->with('success', $request->amount . ' AZN uğurla ' . $request->account_number . ' hesabına göndərildi!');
    }
}