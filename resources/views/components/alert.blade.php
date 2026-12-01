@props(['type' => 'info', 'message' => ''])
@php($styles = match($type) {
    'success' => 'bg-[#E8F5EE] border-[#1B6B3A] text-[#14532D]',
    'error' => 'bg-[#FEE2E2] border-[#9B1C1C] text-[#7F1D1D]',
    'warning' => 'bg-[#FFEDD5] border-[#9A5B13] text-[#7C2D12]',
    default => 'bg-[#F3ECE0] border-[#C59B27] text-[#231F20]',
})
<div role="status" aria-live="polite" class="border-l-4 p-4 rounded-r-md text-sm font-medium {{ $styles }}">
    {{ $message ?: $slot }}
</div>

