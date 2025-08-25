<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request) {
        $query = Transaction::orderBy("created_at", "desc");

        if ($request->has("start_date") && $request->has("end_date")) {
            $query->whereBetween("created_at", [$request->start_date, $request->end_date . ' 23:59:59']);
        }

        $transactions = $query->paginate(3);
        return view('admin.reports', compact('transactions'));
    }
}
