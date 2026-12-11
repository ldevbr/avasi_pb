<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="text-center pb-20 border-b border-(--b-text)/20">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-9">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <ul class="flex flex-wrap -mb-4 -mx-3 items-center justify-center">
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @if ($elements['secondary_button'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
        @if ($elements['link'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
        @if ($elements['link_4'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
        @if ($elements['link_5'])
        <li class="w-1/2 md:w-1/3 lg:w-auto px-3 mb-4">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn-secondary inline-block w-32 py-2 px-6 border font-semibold font-heading'])</li>
        @endif
      </ul>
      <div class="flex mt-20 -mx-4 flex-wrap text-left">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-auto px-4 mb-10 lg:mb-0">
          <h3 class="mb-3 text-xl text-(--b-accent) font-bold font-heading">{{ $item['title'] }}</h3>
          <p class="text-2xl md:text-3xl text-(--b-heading) font-bold font-heading">{{ $item['text'] }}</p>
        </div>
        @endforeach
        @endif
        <div class="w-auto md:ml-auto px-4">
          <div class="flex flex-wrap items-center">
            @if ($elements['note'] && filled($data['note']))
            <h3 class="mr-10 text-xl text-(--b-accent) font-bold font-heading">{{ $data['note'] }}</h3>
            @endif
            <div class="flex">
              <span class="inline-flex items-center justify-center w-12 h-12 mr-2 rounded-full">
              </span>
              <span class="inline-flex items-center justify-center w-12 h-12 mr-2 rounded-full">
              </span>
              <span class="inline-flex items-center justify-center w-12 h-12 rounded-full">
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="mt-10 text-center">
      <p class="text-(--b-background)">{{ $data['copyright'] }}</p>
    </div>
    @endif
  </div>
</div>
