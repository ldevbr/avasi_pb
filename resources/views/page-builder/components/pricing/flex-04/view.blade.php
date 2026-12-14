<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h3 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="pb-card flex flex-col pt-8 pb-8 bg-(--b-surface) shadow-md hover:scale-105 transition duration-500">
          <div class="px-8 pb-8">
            <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['name'] }}</h3>
            <div class="mb-6">
              <span class="relative -top-10 right-1 text-(--b-heading)">{{ $item['text'] }}</span>
              <span class="text-6xl md:text-7xl text-(--b-heading) font-semibold">{{ $loop->iteration }}</span>
              <span class="inline-block ml-1 text-(--b-text)">{{ $item['period'] }}</span>
            </div>
            <p class="mb-6 text-(--b-text)">{{ $item['extra_text'] }}</p>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn mb-4 w-full shadow-xs'])@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary w-full shadow-xs'])
          </div>
          <div class="border-b border-(--b-text)/20"></div>
          <ul class="self-start px-8 pt-8">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-3 text-(--b-text) font-medium">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      @endforeach
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="pb-card flex flex-col pt-8 pb-8 bg-(--b-surface) shadow-md hover:scale-105 transition duration-500">
          <div class="px-8 pb-8">
            <div class="flex flex-wrap items-center justify-between mb-6">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mr-3 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="text-sm inline-block py-px px-2 text-(--b-button-text) bg-(--b-accent) uppercase rounded-full">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            <div class="mb-6">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="relative -top-10 right-1 text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span class="text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="inline-block ml-1 text-(--b-text)">{{ $data['extra_text_5'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="mb-6 text-(--b-text)">{{ $data['extra_text_6'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-4 w-full shadow-xs'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full shadow-xs'])
            @endif
          </div>
          <div class="border-b border-(--b-text)/20"></div>
          @if ($elements['items'] && filled($data['items']))
          <ul class="self-start px-8 pt-8">
            @foreach ($data['items'] as $item)
            <li class="flex items-center mb-3 text-(--b-text) font-medium">
              <span>{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
