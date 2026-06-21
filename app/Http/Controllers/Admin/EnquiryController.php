<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index()
    {
        $total = Enquiry::count();

        $enquiries = Enquiry::query()
            ->when(request('search'), fn ($q, $v) =>
                $q->where(fn ($q) => $q
                    ->where('full_name', 'like', "%{$v}%")
                    ->orWhere('email', 'like', "%{$v}%")
                )
            )
            ->when(request('service'), fn ($q, $v) => $q->where('service', $v))
            ->when(request('status'),  fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->get();

        $isFiltered = request()->hasAny(['search', 'service', 'status']);

        return view('admin.enquiries.index', compact('enquiries', 'total', 'isFiltered'));
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Enquiry $enquiry)
    {
        request()->validate([
            'status' => ['required', Rule::in(Enquiry::STATUSES)],
        ]);

        $enquiry->update(['status' => request('status')]);

        return redirect()->route('admin.enquiries.show', $enquiry)
            ->with('success', 'Status updated.');
    }
}
