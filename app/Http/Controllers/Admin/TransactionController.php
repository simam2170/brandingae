<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\PaymentReceivedNotification;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all');

        // Define filters
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $month = $request->get('month');
        $year = $request->get('year');

        // Deposits (Orders that are paid/completed)
        $depositsQuery = Order::whereIn('status', ['paid', 'selesai', 'proses', 'dikirim']);

        // Withdrawals
        $withdrawalsQuery = Withdrawal::with('mitra.profile');

        // Apply filters
        if ($startDate && $endDate) {
            $depositsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $withdrawalsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($month && $year) {
            $depositsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
            $withdrawalsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
        } elseif ($year) {
            $depositsQuery->whereYear('created_at', $year);
            $withdrawalsQuery->whereYear('created_at', $year);
        }

        // Handle tabs
        if ($tab === 'deposits') {
            $transactions = $depositsQuery->latest()->paginate(10);
        } elseif ($tab === 'withdrawals') {
            $transactions = $withdrawalsQuery->latest()->paginate(10);
        } else {
            // For 'all' tab, we'll fetch deposits for now
            $transactions = $depositsQuery->latest()->paginate(10);
        }

        // Apply filters to stats too
        $totalOrdersQuery = Order::whereIn('status', ['paid', 'selesai', 'proses', 'dikirim']);
        $approvedWdQuery = Withdrawal::where('status', 'approved');
        $pendingWdQuery = Withdrawal::where('status', 'pending');

        if ($startDate && $endDate) {
            $totalOrdersQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $approvedWdQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $pendingWdQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($month && $year) {
            $totalOrdersQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
            $approvedWdQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
            $pendingWdQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
        } elseif ($year) {
            $totalOrdersQuery->whereYear('created_at', $year);
            $approvedWdQuery->whereYear('created_at', $year);
            $pendingWdQuery->whereYear('created_at', $year);
        }

        $totalOrders = $totalOrdersQuery->sum('total');
        $approvedWithdrawals = $approvedWdQuery->sum('amount');

        $stats = [
            'total_volume' => $totalOrders - $approvedWithdrawals,
            'pending_withdrawals' => $pendingWdQuery->count(),
            'net_revenue' => $totalOrders * 0.1, // Assuming 10% fee
        ];

        return view('admin.transactions.index', compact('transactions', 'stats', 'tab', 'startDate', 'endDate', 'month', 'year'));
    }

    public function export(Request $request)
    {
        $tab = $request->get('tab', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $month = $request->get('month');
        $year = $request->get('year');

        $depositsQuery = Order::whereIn('status', ['paid', 'selesai', 'proses', 'dikirim'])->with('user');
        $withdrawalsQuery = Withdrawal::with('mitra.profile');

        // Apply filters to queries
        if ($startDate && $endDate) {
            $depositsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $withdrawalsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($month && $year) {
            $depositsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
            $withdrawalsQuery->whereMonth('created_at', $month)->whereYear('created_at', $year);
        } elseif ($year) {
            $depositsQuery->whereYear('created_at', $year);
            $withdrawalsQuery->whereYear('created_at', $year);
        }

        $allData = collect();

        if ($tab === 'deposits' || $tab === 'all') {
            $deposits = $depositsQuery->latest()->get()->map(function ($item) {
                return [
                    'ID' => 'TRX-' . $item->id,
                    'Type' => 'Deposit (Order)',
                    'Mitra/User' => $item->user->name ?? 'Guest',
                    'Amount' => $item->total,
                    'Date' => $item->created_at->format('Y-m-d H:i:s'),
                    'Status' => 'Success',
                ];
            });
            $allData = $allData->merge($deposits);
        }

        if ($tab === 'withdrawals' || $tab === 'all') {
            $withdrawals = $withdrawalsQuery->latest()->get()->map(function ($item) {
                return [
                    'ID' => 'WD-' . $item->id,
                    'Type' => 'Withdrawal',
                    'Mitra/User' => $item->mitra->profile->nama_mitra ?? $item->mitra->name ?? 'Unknown',
                    'Amount' => $item->amount,
                    'Date' => $item->created_at->format('Y-m-d H:i:s'),
                    'Status' => ucfirst($item->status),
                ];
            });
            $allData = $allData->merge($withdrawals);
        }

        // Sort by date descending
        $allData = $allData->sortByDesc('Date');

        $fileName = 'transactions-export-' . date('Y-m-d') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['ID', 'Type', 'Mitra/User', 'Amount (Rp)', 'Date', 'Status'];

        $callback = function () use ($allData, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($allData as $row) {
                fputcsv($file, [
                    $row['ID'],
                    $row['Type'],
                    $row['Mitra/User'],
                    $row['Amount'],
                    $row['Date'],
                    $row['Status']
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function approveWithdrawal(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_transfer_' . $withdrawal->id . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/transfer_proofs'), $filename);

            $withdrawal->update([
                'status' => 'approved',
                'bukti_transfer' => $filename,
                'processed_at' => now(),
                'admin_note' => $request->admin_note,
            ]);

            // Notify mitra
            $withdrawal->mitra->notify(new PaymentReceivedNotification($withdrawal));

            return redirect()->back()->with('success', 'Withdrawal request approved and proof uploaded.');
        }

        return redirect()->back()->with('error', 'Please upload a transfer proof.');
    }

    public function rejectWithdrawal(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        // When rejecting, we should probably return the balance back to mitra
        DB::transaction(function () use ($withdrawal, $request) {
            $withdrawal->update([
                'status' => 'rejected',
                'processed_at' => now(),
                'admin_note' => $request->admin_note,
            ]);

            $withdrawal->mitra->increment('balance', $withdrawal->amount);
        });

        return redirect()->back()->with('success', 'Withdrawal request rejected and balance returned to mitra.');
    }
}
