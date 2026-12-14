<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-md mx-auto">
          <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-8">
            @foreach ($data['items'] as $item)
            <li class="flex items-center mb-4">
              <span class="text-(--b-text)">{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
          <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-auto mb-2 md:mb-0 md:mr-4 shadow-xs'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full md:w-auto border-transparent shadow-xs'])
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
