<?php

namespace App\Http\Controllers;

use App\Models\Holding;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ReportController extends Controller
{
    /**
     * In-browser portfolio report (reporting requirement: view).
     */
    public function portfolio()
    {
        $data = $this->buildReportData();
        return view('reports.portfolio', $data);
    }

    /**
     * Downloadable PDF portfolio report (reporting requirement: pdf + QR bonus).
     */
    public function portfolioPdf()
    {
        $data = $this->buildReportData();

        // Bonus: QR code of the user's wallet address (or email fallback)
        $qrContent = Auth::user()->wallet_address ?: Auth::user()->email;
        $data['qrCode'] = base64_encode(
            QrCode::format('svg')
                ->size(160)
                ->margin(0)
                ->errorCorrection('M')
                ->generate($qrContent)
        );
        $data['qrContent'] = $qrContent;

        $pdf = Pdf::loadView('pdf.portfolio', $data)->setPaper('a4');

        $filename = 'portfolio-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Individual transaction receipt as a PDF.
     */
    public function transactionReceiptPdf(Transaction $transaction)
    {
        $user = Auth::user();
        if (! $user->hasRole('Admin') && $transaction->user_id !== $user->id) {
            abort(403);
        }
        $transaction->load('coin', 'user');

        $qrContent = route('transactions.show', $transaction);
        $qrCode = base64_encode(
            QrCode::format('svg')->size(120)->margin(0)->generate($qrContent)
        );

        $pdf = Pdf::loadView('pdf.transaction-receipt', compact('transaction', 'qrCode'));
        return $pdf->download('receipt-' . $transaction->id . '.pdf');
    }

    /**
     * Complex reporting query: aggregated portfolio, stats, top performers.
     */
    private function buildReportData(): array
    {
        $user = Auth::user();
        $userId = $user->id;

        // Complex query with JOIN, calculated columns, and aggregation
        $portfolio = Holding::query()
            ->join('coins', 'holdings.coin_id', '=', 'coins.id')
            ->where('holdings.user_id', $userId)
            ->where('holdings.quantity', '>', 0)
            ->select([
                'coins.symbol',
                'coins.name',
                'coins.current_price',
                'holdings.quantity',
                'holdings.avg_buy_price',
                'holdings.total_invested',
                DB::raw('(holdings.quantity * coins.current_price) as current_value'),
                DB::raw('(holdings.quantity * coins.current_price - holdings.total_invested) as profit_loss'),
                DB::raw('CASE WHEN holdings.total_invested > 0
                         THEN ((holdings.quantity * coins.current_price - holdings.total_invested) / holdings.total_invested) * 100
                         ELSE 0 END as profit_loss_percent'),
            ])
            ->orderByDesc('current_value')
            ->get();

        $totals = [
            'invested' => $portfolio->sum('total_invested'),
            'current_value' => $portfolio->sum('current_value'),
            'profit_loss' => $portfolio->sum('profit_loss'),
            'holdings_count' => $portfolio->count(),
        ];
        $totals['profit_loss_percent'] = $totals['invested'] > 0
            ? ($totals['profit_loss'] / $totals['invested']) * 100
            : 0;

        // Transaction stats via conditional aggregation
        $stats = Transaction::where('user_id', $userId)
            ->selectRaw('COUNT(*) as total_tx')
            ->selectRaw("SUM(CASE WHEN type = 'buy' THEN total ELSE 0 END) as total_bought")
            ->selectRaw("SUM(CASE WHEN type = 'sell' THEN total ELSE 0 END) as total_sold")
            ->first();

        $topPerformers = $portfolio->sortByDesc('profit_loss_percent')->take(3);
        $worstPerformers = $portfolio->sortBy('profit_loss_percent')->take(3);

        return compact('user', 'portfolio', 'totals', 'stats', 'topPerformers', 'worstPerformers');
    }
}
