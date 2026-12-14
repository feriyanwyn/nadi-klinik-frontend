@php
    $steps = [
        1 => 'Registrasi',
        2 => $visitType === 'kecantikan' ? 'Perawatan' : 'Keluhan',
        3 => 'Tindakan',
        4 => 'Pembayaran',
        5 => 'Resume',
    ];
    $accentBg = $visitType === 'kecantikan' ? 'bg-[#9c245e]' : 'bg-[#244ecb]';
    $accentText = $visitType === 'kecantikan' ? 'text-[#9c245e]' : 'text-[#244ecb]';
@endphp

<div class="bg-white border border-[#dfe6f0] rounded-[13px] px-5 py-3.5 overflow-x-auto">
    <div class="flex items-center justify-between min-w-[540px] gap-2">
        @foreach ($steps as $num => $label)
            <div class="flex items-center gap-2.5">
                @if ($num < $currentStep)
                    <span class="w-6 h-6 rounded-full bg-[#edf3ff] text-[#244ecb] flex items-center justify-center text-[11px] font-bold">✓</span>
                    <span class="text-[12px] font-medium text-[#536780]">{{ $label }}</span>
                @elseif ($num === $currentStep)
                    <span class="w-6 h-6 rounded-full {{ $accentBg }} text-white flex items-center justify-center text-[11px] font-bold">{{ $num }}</span>
                    <span class="text-[12px] font-bold {{ $accentText }}">{{ $label }}</span>
                @else
                    <span class="w-6 h-6 rounded-full bg-[#f1f5f9] text-[#64748b] flex items-center justify-center text-[11px] font-semibold">{{ $num }}</span>
                    <span class="text-[12px] font-medium text-[#64748b]">{{ $label }}</span>
                @endif
            </div>
            @if (! $loop->last)
                <div class="flex-1 h-px bg-[#e1e8f1] mx-2"></div>
            @endif
        @endforeach
    </div>
</div>
