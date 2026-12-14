<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-center mb-12 -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-4 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mt-2 text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:ml-auto max-w-md">
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
      </div>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="pb-card flex flex-wrap items-center bg-(--b-surface) p-6 lg:p-12 mb-6">
      <div class="w-full lg:w-1/5 px-4 mb-4 lg:mb-0 self-start">
        <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
      </div>
      <div class="w-full lg:w-2/5 px-4 mb-4 lg:mb-0">
        <ul class="text-base lg:text-lg">
          @foreach ($pb->lines($item['features']) as $line)
          <li class="mb-2 flex items-center">
            <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p>{{ $line }}</p>
          </li>
          @endforeach
          </ul>
      </div>
      <div class="w-full lg:w-1/5 px-4 mb-8 lg:mb-0 lg:text-center">
        <span class="pb-price inline-block mb-2">{{ $item['price'] }}</span>
        <p class="text-(--b-text)">{{ $item['period'] }}</p>
      </div>
      <div class="w-full lg:w-1/5 px-4 lg:text-right">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])</div>
    </div>
    @endforeach
    </div>
</div>
