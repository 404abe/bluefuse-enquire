@extends('layouts.app')

@section('title', 'Enquiry Received')

@section('content')
<div class="max-w-xl">
    <div class="rounded-md border border-green-200 bg-green-50 px-5 py-4 mb-8">
        <p class="font-medium text-green-800">Your enquiry has been received.</p>
        <p class="text-sm text-green-700 mt-1">We'll be in touch shortly.</p>
    </div>

    <dl class="divide-y divide-gray-100 border border-gray-200 rounded-md overflow-hidden text-sm">
        <div class="flex gap-4 px-4 py-3 bg-white">
            <dt class="w-32 shrink-0 font-medium text-gray-500">Reference</dt>
            <dd class="font-mono font-semibold">{{ $enquiry->reference }}</dd>
        </div>
        <div class="flex gap-4 px-4 py-3 bg-gray-50">
            <dt class="w-32 shrink-0 font-medium text-gray-500">Name</dt>
            <dd>{{ $enquiry->full_name }}</dd>
        </div>
        <div class="flex gap-4 px-4 py-3 bg-white">
            <dt class="w-32 shrink-0 font-medium text-gray-500">Email</dt>
            <dd>{{ $enquiry->email }}</dd>
        </div>
        <div class="flex gap-4 px-4 py-3 bg-gray-50">
            <dt class="w-32 shrink-0 font-medium text-gray-500">Service</dt>
            <dd>{{ $enquiry->service }}</dd>
        </div>
        <div class="flex gap-4 px-4 py-3 bg-white">
            <dt class="w-32 shrink-0 font-medium text-gray-500">Message</dt>
            <dd class="whitespace-pre-wrap">{{ $enquiry->message }}</dd>
        </div>
    </dl>

    <a href="{{ route('enquiries.create') }}" class="mt-6 inline-block text-sm text-gray-500 hover:text-gray-900 underline underline-offset-2">
        Submit another enquiry
    </a>
</div>
@endsection
