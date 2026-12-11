<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="text-center mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="max-w-md mx-auto px-6 py-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-lg font-extrabold">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="flex justify-center items-start mb-8">{{ $data['extra_text_3'] }}</div>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full py-4 px-6 mb-12 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
          @if ($elements['items'] && filled($data['items']))
          <div class="text-left">
            @foreach ($data['items'] as $item)
            <div class="flex mb-4 items-center">
              <span class="text-lg font-extrabold">{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="max-w-md mx-auto px-6 py-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          @if ($elements['note'] && filled($data['note']))
          <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-(--b-heading)">{{ $data['note'] }}</h2>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-lg font-extrabold">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <div class="flex justify-center items-start mb-8">{{ $data['extra_text_5'] }}</div>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full py-4 px-6 mb-12 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <div class="text-left">
            @foreach ($data['items_2'] as $item)
            <div class="flex mb-4 items-center">
              <span class="text-lg font-extrabold">{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="max-w-md mx-auto px-6 py-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-(--b-heading)">{{ $data['extra_text_6'] }}</h2>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <p class="text-lg font-extrabold">{{ $data['extra_text_7'] }}</p>
          @endif
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <div class="flex justify-center items-start mb-8">{{ $data['extra_text_8'] }}</div>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block w-full py-4 px-6 mb-12 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          <div class="text-left">
            @foreach ($data['items_3'] as $item)
            <div class="flex mb-4 items-center">
              <span class="text-lg font-extrabold">{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
