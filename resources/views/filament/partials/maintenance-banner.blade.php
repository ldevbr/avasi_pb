@if ($show)
    <div class="bg-warning-500 px-4 py-2 text-center text-sm font-medium text-white" role="alert">
        {{ __('maintenance.banner') }}
        @if (filled($message))
            {{ $message }}
        @endif
    </div>
@endif
