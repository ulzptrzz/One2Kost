@props([
    'actionUrl' => null,
    'actionLabel' => null,
])

@php
    $flashItems = [];

    if (session()->has('status')) {
        $flashItems[] = [
            'type' => 'success',
            'message' => (string) session('status'),
            'actionUrl' => $actionUrl,
            'actionLabel' => $actionLabel,
        ];
    }

    if (session()->has('success')) {
        $flashItems[] = [
            'type' => 'success',
            'message' => (string) session('success'),
            'actionUrl' => $actionUrl,
            'actionLabel' => $actionLabel,
        ];
    }

    if (session()->has('renewal_message')) {
        $flashItems[] = [
            'type' => 'success',
            'message' => (string) session('renewal_message'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

    if (session()->has('error')) {
        $flashItems[] = [
            'type' => 'error',
            'message' => (string) session('error'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

    if (session()->has('booking_error')) {
        $flashItems[] = [
            'type' => 'error',
            'message' => (string) session('booking_error'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }
@endphp

@foreach ($flashItems as $flashIndex => $flashItem)
    <div
        wire:key="toast-flash-{{ $flashIndex }}-{{ md5($flashItem['type'].'|'.$flashItem['message'].'|'.microtime()) }}"
        x-data
        x-init="$nextTick(() => $dispatch('app-toast', @js($flashItem)))"
        class="hidden"
        aria-hidden="true"
    ></div>
@endforeach
