<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
        <div class="max-w-sm">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="lg:max-w-2xl ml-auto">
            <div class="flex flex-col sm:flex-row mb-8 border-b border-(--b-text)/20">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-8'])
                @if ($elements['secondary_button'])
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block pt-4 pb-5 mr-8 border-b-2 border-transparent'])
                @endif
                @if ($elements['link'])
                @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block pt-4 pb-5 mr-8 border-b-2 border-transparent'])
                @endif
                @if ($elements['link_2'])
                @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block pt-4 pb-5 mr-8 border-b-2 border-transparent'])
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
  </div>
</div>
