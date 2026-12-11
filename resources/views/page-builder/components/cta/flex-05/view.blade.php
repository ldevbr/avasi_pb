<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-md mx-auto">
          <h2 class="mb-8 text-4xl md:text-5xl font-heading font-bold text-(--b-heading) md:leading-15">{{ $data['title'] }}</h2>
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-8">
            @foreach ($data['items'] as $item)
            <li class="flex items-center mb-4">
              <span class="text-lg md:text-xl font-heading text-(--b-text)">{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
          <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex items-center justify-center px-7 py-3 h-14 w-full md:w-auto mb-2 md:mb-0 md:mr-4 text-lg leading-7 font-medium border shadow-xs'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-flex items-center justify-center px-7 py-3 h-14 w-full md:w-auto text-lg leading-7 font-medium border border-transparent shadow-xs'])
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="relative max-w-max mx-auto">
        </div>
      </div>
    </div>
  </div>
</div>
