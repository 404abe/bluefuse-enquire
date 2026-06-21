@extends('layouts.app')

@section('title', 'Admin — All Enquiries')

@section('content')
<a href="{{ route('enquiries.create') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-900 mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 5-7 7 7 7"/></svg>
    Back to form
</a>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Enquiries</h1>
    <span class="text-sm text-gray-500">
        {{ $enquiries->count() }}{{ $isFiltered ? " of {$total}" : '' }} {{ Str::plural('enquiry', $total) }}
    </span>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.enquiries.index') }}" role="search" aria-label="Filter enquiries" class="mb-6">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-48">
            <label for="search" class="sr-only">Search by name or email</label>
            <input
                type="search"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name or email…"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900"
            >
        </div>

        <div>
            <label for="filter_service" class="sr-only">Filter by service</label>
            <select
                id="filter_service"
                name="service"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900"
            >
                <option value="">All services</option>
                @foreach (\App\Models\Enquiry::SERVICES as $svc)
                    <option value="{{ $svc }}" {{ request('service') === $svc ? 'selected' : '' }}>{{ $svc }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter_status" class="sr-only">Filter by status</label>
            <select
                id="filter_status"
                name="status"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900"
            >
                <option value="">All statuses</option>
                @foreach (\App\Models\Enquiry::STATUSES as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button
            type="submit"
            class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
        >
            Filter
        </button>

        @if ($isFiltered)
            <a
                href="{{ route('admin.enquiries.index') }}"
                class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
            >
                Clear
            </a>
        @endif
    </div>
</form>

@if ($enquiries->isEmpty())
    <p class="text-gray-500 text-sm py-8 text-center">
        {{ $isFiltered ? 'No enquiries match your filters.' : 'No enquiries yet.' }}
    </p>
@else
    <div class="overflow-x-auto rounded-md border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="sr-only">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($enquiries as $enquiry)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $enquiry->reference }}</td>
                        <td class="px-4 py-3 font-medium">{{ $enquiry->full_name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $enquiry->email }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $enquiry->service }}</td>
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                            <time datetime="{{ $enquiry->created_at->toIso8601String() }}">
                                {{ $enquiry->created_at->format('d M Y') }}
                            </time>
                        </td>
                        <td class="px-4 py-3">
                            @include('admin.enquiries._status_badge', ['status' => $enquiry->status])
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a
                                href="{{ route('admin.enquiries.show', $enquiry) }}"
                                class="text-gray-500 hover:text-gray-900 underline underline-offset-2"
                                aria-label="View enquiry from {{ $enquiry->full_name }}"
                            >
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
