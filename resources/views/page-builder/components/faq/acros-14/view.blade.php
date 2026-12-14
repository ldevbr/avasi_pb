<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="max-w-3xl mx-auto">
        <div class="pb-card sm:flex mb-10 items-center justify-between p-2 border border-(--b-text)/20">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-36'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block w-full sm:w-36 py-3 text-center rounded-xs'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block w-full sm:w-36 py-3 text-center rounded-xs'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block w-full sm:w-36 py-3 text-center rounded-xs'])
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-block w-full sm:w-36 py-3 text-center rounded-xs'])
            @endif
        </div>
        @foreach ($data['questions'] as $item)
        <div class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $loop->iteration }}</div>
            </div>
            <div class="px-6 pt-1 mr-auto">
              <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
              <div class="duration-500">
                  <p class="mt-4">{{ $item['answer'] }}</p>
              </div>
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
        @endforeach
          </div>
  </div>
</div>
