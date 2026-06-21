@extends('layouts.app')

@section('title', 'Enquiry ' . $enquiry->reference)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.enquiries.index') }}" class="text-sm text-gray-500 hover:text-gray-900 underline underline-offset-2">
        ← All enquiries
    </a>
</div>

<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-semibold">{{ $enquiry->full_name }}</h1>
        <p class="text-gray-500 text-sm mt-0.5 font-mono">{{ $enquiry->reference }}</p>
    </div>
    @include('admin.enquiries._status_badge', ['status' => $enquiry->status])
</div>

@if (session('success'))
    <div role="status" class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Details --}}
    <div class="md:col-span-2">
        <div class="rounded-md border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Details</div>
            <dl class="divide-y divide-gray-100 text-sm">
                <div class="flex gap-4 px-4 py-3">
                    <dt class="w-28 shrink-0 font-medium text-gray-500">Email</dt>
                    <dd><a href="mailto:{{ $enquiry->email }}" class="underline underline-offset-2">{{ $enquiry->email }}</a></dd>
                </div>
                @if ($enquiry->phone)
                <div class="flex gap-4 px-4 py-3">
                    <dt class="w-28 shrink-0 font-medium text-gray-500">Phone</dt>
                    <dd>{{ $enquiry->phone }}</dd>
                </div>
                @endif
                <div class="flex gap-4 px-4 py-3">
                    <dt class="w-28 shrink-0 font-medium text-gray-500">Service</dt>
                    <dd>{{ $enquiry->service }}</dd>
                </div>
                <div class="flex gap-4 px-4 py-3">
                    <dt class="w-28 shrink-0 font-medium text-gray-500">Received</dt>
                    <dd>{{ $enquiry->created_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>

        <div class="mt-4 rounded-md border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Message</div>
            <p class="px-4 py-3 text-sm whitespace-pre-wrap leading-relaxed">{{ $enquiry->message }}</p>
        </div>
    </div>

    {{-- Status panel --}}
    <div>
        <div class="rounded-md border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Update status</div>
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="px-4 py-3">
                @csrf
                @method('PATCH')

                <fieldset>
                    <legend class="sr-only">Enquiry status</legend>
                    <div class="space-y-2">
                        @foreach (\App\Models\Enquiry::STATUSES as $status)
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $status }}"
                                    {{ $enquiry->status === $status ? 'checked' : '' }}
                                    class="accent-gray-900"
                                >
                                <span class="text-sm">
                                    @include('admin.enquiries._status_badge', ['status' => $status])
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button
                    type="submit"
                    class="mt-4 w-full rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
                >
                    Save status
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
