@extends('layouts.app')

@section('title', 'Submit an Enquiry')

@section('content')
<div style="display:flex;align-items:flex-start;gap:60px;">
    <div style="flex:1;max-width:576px;">
    <h1 class="text-2xl font-semibold mb-1">Get in touch</h1>
    <p class="text-gray-500 mb-8 text-sm">Fill in the form and we'll get back to you as soon as possible.</p>

    @if ($errors->any())
        <div role="alert" aria-live="assertive" class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-medium mb-1">Please fix the following:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('enquiries.store') }}" novalidate>
        @csrf

        {{-- Full name --}}
        <div class="mb-5">
            <label for="full_name" class="block text-sm font-medium mb-1">
                Full name <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name') }}"
                autocomplete="name"
                required
                aria-required="true"
                aria-invalid="{{ $errors->has('full_name') ? 'true' : 'false' }}"
                @if($errors->has('full_name')) aria-describedby="full_name_error" @endif
                class="w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 {{ $errors->has('full_name') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}"
            >
            @error('full_name')
                <p id="full_name_error" role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-5">
            <label for="email" class="block text-sm font-medium mb-1">
                Email address <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                aria-required="true"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                @if($errors->has('email')) aria-describedby="email_error" @endif
                class="w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}"
            >
            @error('email')
                <p id="email_error" role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="mb-5">
            <label for="phone" class="block text-sm font-medium mb-1">
                Phone number <span class="text-gray-400 font-normal">(optional)</span>
            </label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                autocomplete="tel"
                aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                @if($errors->has('phone')) aria-describedby="phone_error" @endif
                class="w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 {{ $errors->has('phone') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}"
            >
            @error('phone')
                <p id="phone_error" role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Service --}}
        <div class="mb-5">
            <label for="service" class="block text-sm font-medium mb-1">
                Service <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <select
                id="service"
                name="service"
                required
                aria-required="true"
                aria-invalid="{{ $errors->has('service') ? 'true' : 'false' }}"
                @if($errors->has('service')) aria-describedby="service_error" @endif
                class="w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 {{ $errors->has('service') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}"
            >
                <option value="" disabled {{ old('service') ? '' : 'selected' }}>Select a service…</option>
                @foreach (\App\Models\Enquiry::SERVICES as $svc)
                    <option value="{{ $svc }}" {{ old('service') === $svc ? 'selected' : '' }}>
                        {{ $svc }}
                    </option>
                @endforeach
            </select>
            @error('service')
                <p id="service_error" role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Message --}}
        <div class="mb-7">
            <label for="message" class="block text-sm font-medium mb-1">
                Message <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <textarea
                id="message"
                name="message"
                rows="5"
                required
                aria-required="true"
                aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                @if($errors->has('message')) aria-describedby="message_error" @endif
                class="w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 resize-y {{ $errors->has('message') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }}"
            >{{ old('message') }}</textarea>
            @error('message')
                <p id="message_error" role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <p class="text-xs text-gray-400 mb-4">Fields marked <span aria-hidden="true">*</span><span class="sr-only">with an asterisk</span> are required.</p>

        <button
            type="submit"
            class="rounded-md bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
        >
            Send enquiry
        </button>
    </form>
    </div>
    <div style="padding-top:4px;flex-shrink:0;">
        <img src="/favicon.png" alt="BlueFuse" style="width:160px;height:160px;">
    </div>
</div>
@endsection
