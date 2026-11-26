<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Transaction_detail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            "year" => 'nullable|numeric'
        ]);

        $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        $selectedYear = $request->input("year", date('Y'));

        $transactions = DB::table("transactions")
            ->select(
                DB::raw("MONTH(created_at) as periode"),
                DB::raw("YEAR(created_at) as year"),
                DB::raw("SUM(qty) as total_shoes"),
                DB::raw("SUM(total_amount) as income"),
                DB::raw("COUNT(id) as total_transaction")
            )->whereYear("created_at", $selectedYear)->groupBy(DB::raw("YEAR(created_at), MONTH(created_at)"))->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(["message" => "Data successfully retrivied.", "data" => $transactions]);
        }

        return view('admin.reports.index', compact('transactions', 'months', 'selectedYear'));
    }

    public function printReport(Request $request)
    {
        $validated = $request->validate([
            "year" => 'required|numeric'
        ]);

        $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        $selectedYear = $request->input("year");

        $transactions = DB::table("transactions")
            ->select(
                DB::raw("MONTH(created_at) as periode"),
                DB::raw("YEAR(created_at) as year"),
                DB::raw("SUM(qty) as total_shoes"),
                DB::raw("SUM(total_amount) as income"),
                DB::raw("COUNT(id) as total_transaction")
            )->whereYear("created_at", $selectedYear)->groupBy(DB::raw("YEAR(created_at), MONTH(created_at)"))->get();

        $pdf = Pdf::loadView("admin.reports.report", compact('months', 'transactions', 'selectedYear'));
        return $pdf->stream("laporan.pdf");
    }
}