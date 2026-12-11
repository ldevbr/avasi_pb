<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="absolute inset-0">
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto h-full lg:w-1/2 object-cover', 'placeholderClass' => 'mx-auto h-full lg:w-1/2 object-cover'])
  </div>
  @endif
  <div class="relative container px-4 pt-24 md:pt-40 pb-32 mx-auto">
    @if ($elements['link'])
    <div class="absolute bottom-0 right-0 mb-12 2xl:mb-32 text-center w-full lg:w-auto">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary text-lg font-bold pb-2 border-b'])</div>
    @endif
    <div class="flex flex-wrap items-center -mx-4 mb-12 md:mb-24">
      <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg lg:text-2xl font-bold text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-8 mb-12 lg:mb-16 text-6xl md:text-9xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-12 py-5 text-lg font-bold'])
      </div>
      <div class="hidden lg:block lg:w-2/3 px-4">
        <div class="flex justify-end">
          <span class="inline-flex items-center justify-center w-28 h-28 text-(--b-heading) rounded-full border border-(--b-text)/20 hover:border-(--b-text)/20">
            <svg class="h-6 w-6" width="19" height="34" viewbox="0 0 19 34" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.35111 33.2228L0.834172 24.7059L1.89879 23.6413L9.13287 30.8753L9.12754 0.751973L10.6287 0.751974L10.634 30.8753L17.3357 24.1736L18.4004 25.2382L10.4157 33.2228C10.1217 33.5168 9.64512 33.5168 9.35111 33.2228Z" fill="currentColor"></path>
            </svg>
          </span>
          @if ($elements['note'] && filled($data['note']))
          <p class="hidden lg:block text-(--b-heading) transform rotate-90">{{ $data['note'] }}</p>
          @endif
        </div>
      </div>
      <div class="hidden lg:block w-full px-4 mt-16">
        <div class="relative max-w-sm mx-auto h-1 bg-(--b-background)">
        </div>
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-4xl mx-auto -mb-12 flex flex-wrap items-center justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
