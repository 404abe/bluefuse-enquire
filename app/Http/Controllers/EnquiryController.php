<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function create()
    {
        return view('enquiries.create');
    }

    public function store(StoreEnquiryRequest $request)
    {
        $enquiry = Enquiry::create($request->validated());

        return redirect()->route('enquiries.confirmation', $enquiry)
            ->with('success', true);
    }

    public function confirmation(Enquiry $enquiry)
    {
        return view('enquiries.confirmation', compact('enquiry'));
    }
}
