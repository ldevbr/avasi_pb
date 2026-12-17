<div class="pb-container">
    @include('page-builder.partials.heading')
    @if ($elements['logos'])
        <div class="mt-12 grid grid-cols-2 border-s border-t border-(--b-text)/10 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($data['logos'] as $item)
                <div class="flex items-center justify-center border-e border-b border-(--b-text)/10 px-6 py-8">
                    @include('page-builder.partials.logo', ['logo' => $item['logo'], 'frame' => 'h-10 w-32'])
                </div>
            @endforeach
        </div>
    @endif
</div>
