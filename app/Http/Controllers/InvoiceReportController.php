<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceReportController extends Controller
{
    public function index()
    {
        return view('reports.invoices_report');
    }

    public function Search_invoices(Request $request)
    {
        $rdio = $request->rdio;
        // في حالة البحث بنوع الفاتورة
        if ($rdio == 1) {
            if ($request->type === 'الكل' && $request->start_at == '' && $request->end_at == '') {
                $details = Invoice::all();
                $type = $request->type;
                return view('reports.invoices_report', compact('type', 'details'));
            } elseif ($request->type === 'الكل' && $request->start_at !== '' && $request->end_at !== '') {
                $start_at = date($request->start_at);
                $end_at = date($request->end_at);
                $type = $request->type;
                $details = Invoice::whereBetween('invoice_date', [$start_at, $end_at])->get();
                return view('reports.invoices_report', compact('type', 'start_at', 'end_at', 'details'));
            } else {
                // في حالة عدم تحديد تاريخ
                if ($request->type && $request->start_at == '' && $request->end_at == '') {
                    $details = Invoice::select('*')->where('status', '=', $request->type)->get();
                    $type = $request->type;
                    return view('reports.invoices_report', compact('type', 'details'));
                }
                // في حالة تحديد تاريخ استحقاق
                else {
                    $start_at = date($request->start_at);
                    $end_at = date($request->end_at);
                    $type = $request->type;
                    $details = Invoice::whereBetween('invoice_date', [$start_at, $end_at])->where('status', '=', $request->type)->get();
                    return view('reports.invoices_report', compact('type', 'start_at', 'end_at', 'details'));
                }
            }
        }
        //====================================================================
        // في البحث برقم الفاتورة
        else {
            $details = Invoice::select('*')->where('invoice_number', '=', $request->invoice_number)->get();
            return view('reports.invoices_report', compact('details'));
        }
    }
}
