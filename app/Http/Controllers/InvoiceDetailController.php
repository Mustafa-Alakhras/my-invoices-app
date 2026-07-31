<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\InvoiceAttachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class InvoiceDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $invoices = Invoice::where('id', $id)->first();
        $details = InvoiceDetail::where('invoice_id', $id)->get();
        $attachments = InvoiceAttachment::where('invoice_id', $id)->get();
        return view('invoices.details_invoice', compact('invoices', 'details', 'attachments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(InvoiceDetail $invoiceDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InvoiceDetail $invoiceDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InvoiceDetail $invoiceDetail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $invoices = InvoiceAttachment::findOrFail($request->id_file);
        $invoices->delete();
        Storage::disk('public_uploads')->delete($request->invoice_number . '/' . $request->file_name);
        session()->flash('delete', 'تم حذف المرفق بنجاح');
        return back();
    }
    public function open_file($invoice_number, $file_name)
    {
        $filePath = Storage::disk('public_uploads')->path($invoice_number . '/' . $file_name);
        return response()->file($filePath);
    }
    public function get_file($invoice_number, $file_name)
    {
        //Storage::disk(...)->path(...) gives you the absolute path to the file on disk.
        //response()->download(...) accepts this full path and serves it as a downloadable file.
        $filePath = Storage::disk('public_uploads')->path($invoice_number . '/' . $file_name);
        return response()->download($filePath);
    }
}
