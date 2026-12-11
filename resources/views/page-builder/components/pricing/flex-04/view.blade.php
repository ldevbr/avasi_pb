<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h3 class="mb-4 text-3xl md:text-5xl text-(--b-heading) font-bold tracking-tighter">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-12 text-lg md:text-xl text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="flex flex-col pt-8 pb-8 bg-(--b-surface) rounded-md shadow-md hover:scale-105 transition duration-500">
          <div class="px-8 pb-8">
            <h3 class="mb-6 text-lg md:text-xl text-(--b-heading) font-medium">{{ $item['name'] }}</h3>
            <div class="mb-6">
              <span class="relative -top-10 right-1 text-3xl text-(--b-heading) font-bold">{{ $item['text'] }}</span>
              <span class="text-6xl md:text-7xl text-(--b-heading) font-semibold">{{ $item['price'] }}</span>
              <span class="inline-block ml-1 text-(--b-text) font-semibold">{{ $item['period'] }}</span>
            </div>
            <p class="mb-6 text-(--b-text) font-medium">{{ $item['extra_text'] }}</p>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block py-4 px-7 mb-4 w-full text-base md:text-lg leading-6 font-medium text-center shadow-xs'])@include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary inline-block py-3 px-7 w-full font-medium text-center shadow-xs'])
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
        <div class="flex flex-col pt-8 pb-8 bg-(--b-surface) rounded-md shadow-md hover:scale-105 transition duration-500">
          <div class="px-8 pb-8">
            <div class="flex flex-wrap items-center justify-between mb-6">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mr-3 text-lg md:text-xl text-(--b-heading) font-medium">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="inline-block py-px px-2 text-xs leading-5 text-(--b-button-text) bg-(--b-accent) font-medium uppercase rounded-full">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            <div class="mb-6">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="relative -top-10 right-1 text-3xl text-(--b-heading) font-bold">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span class="text-6xl md:text-7xl text-(--b-heading) font-semibold">{{ $data['extra_text_4'] }}</span>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="inline-block ml-1 text-(--b-text) font-semibold">{{ $data['extra_text_5'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="mb-6 text-(--b-text) font-medium">{{ $data['extra_text_6'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-7 mb-4 w-full text-base md:text-lg leading-6 font-medium text-center shadow-xs'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block py-3 px-7 w-full font-medium text-center shadow-xs'])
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
