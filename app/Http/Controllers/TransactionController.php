<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function pos()
    {
        return view('kasir.pos', [
            'categories' => Category::orderBy('name')->get(),
            'menus' => Menu::with('category')->where('is_available', true)->where('stock', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'payment_method' => 'required|in:tunai,qris',
            'paid_amount' => 'required_if:payment_method,tunai|nullable|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'items.required' => 'Keranjang pesanan tidak boleh kosong.',
            'paid_amount.required_if' => 'Nominal bayar wajib diisi untuk pembayaran tunai.',
        ]);

        // Gabungkan kuantitas per menu agar validasi stok akurat
        $quantities = collect($validated['items'])->groupBy('menu_id')->map->sum('quantity');

        $transaction = DB::transaction(function () use ($validated, $quantities) {
            $menus = Menu::whereIn('id', $quantities->keys())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $details = [];

            // Validasi stok menu, hitung subtotal, dan kurangi stok
            foreach ($quantities as $menuId => $qty) {
                $menu = $menus->get($menuId);
                if (!$menu || !$menu->is_available || $menu->stock < $qty) {
                    throw ValidationException::withMessages(['items' => 'Stok ' . ($menu->name ?? 'Menu') . ' tidak mencukupi.']);
                }
                $subtotal = $menu->price * $qty;
                $total += $subtotal;
                $details[] = ['menu_id' => $menu->id, 'quantity' => $qty, 'price' => $menu->price, 'subtotal' => $subtotal];
                $menu->decrement('stock', $qty);
            }

            // Hitung nominal bayar dan kembalian sesuai metode pembayaran
            $isQris = $validated['payment_method'] === 'qris';
            $paid = $isQris ? $total : (int) ($validated['paid_amount'] ?? 0);
            if (!$isQris && $paid < $total) {
                throw ValidationException::withMessages(['paid_amount' => 'Nominal bayar kurang dari total belanja.']);
            }

            $transaction = Transaction::create([
                'invoice_code' => 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'user_id' => auth()->id(),
                'customer_name' => trim($validated['customer_name']),
                'total_amount' => $total,
                'paid_amount' => $paid,
                'change_amount' => $paid - $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'diproses',
            ]);
            $transaction->details()->createMany($details);
            return $transaction;
        });

        return redirect()->route('kasir.struk', $transaction->id)->with('success', 'Transaksi berhasil diproses.');
    }

    public function struk($id)
    {
        return view('kasir.struk', ['transaction' => Transaction::with(['details.menu', 'user'])->findOrFail($id)]);
    }

    public function antrean()
    {
        return view('kasir.antrean', ['transactions' => Transaction::with(['user', 'details.menu'])->where('status', 'diproses')->oldest()->get()]);
    }

    public function selesai($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => 'selesai']);
        return redirect()->route('kasir.antrean')->with('success', "Pesanan {$transaction->invoice_code} selesai.");
    }
}