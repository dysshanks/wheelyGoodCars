@props(['type' => 'success', 'message'])

<div class="alert alert--{{ $type }} fade-in">
    <span>{{ $type === 'success' ? '✓' : '✗' }} {{ $message }}</span>
</div>
