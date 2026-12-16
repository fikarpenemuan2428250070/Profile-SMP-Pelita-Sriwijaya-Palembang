<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::latest()->get();
        return view('portal.inquiries', compact('inquiries'));
    }

    public function toggleStatus(Inquiry $inquiry)
    {
        $inquiry->update([
            'status' => $inquiry->status === 'belum_dibalas' ? 'sudah_dibalas' : 'belum_dibalas',
        ]);

        return back()->with('success', 'Status pesan wali murid diperbarui.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}