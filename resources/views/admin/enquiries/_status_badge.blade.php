@php
    $colours = [
        'new'         => 'bg-blue-50 text-blue-700 border-blue-200',
        'in_progress' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
        'reviewed'    => 'bg-green-50 text-green-700 border-green-200',
        'closed'      => 'bg-gray-100 text-gray-500 border-gray-200',
    ];
    $labels = [
        'new'         => 'New',
        'in_progress' => 'In progress',
        'reviewed'    => 'Reviewed',
        'closed'      => 'Closed',
    ];
    $colour = $colours[$status] ?? 'bg-gray-100 text-gray-500 border-gray-200';
    $label  = $labels[$status] ?? ucfirst($status);
@endphp
<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $colour }}">
    {{ $label }}
</span>
