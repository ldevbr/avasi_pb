<div class="font-medium overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-lg leading-6 font-normal text-(--b-text) mb-20 lg:mb-36">{{ $data['subtitle'] }}</p>
    @endif
    <div class="md:grid md:grid-cols-2 xl:grid-cols-4 border border-(--b-text)/20 rounded-4xl overflow-hidden">
      <div class="py-16 px-6 md:px-10 flex flex-col justify-between md:border-b border-(--b-text)/20 xl:border-b-0">
        <div>
          <div class="flex justify-between items-center mb-8">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mr-2 font-heading text-6xl md:text-7xl leading-10 tracking-tight text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="relative max-w-max">
              <span class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-(--b-background) text-3xl md:text-6xl">{{ $data['extra_text_2'] }}</span>
            </div>
            @endif
          </div>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="font-heading text-3xl flex items-center mb-14">{{ $data['extra_text_3'] }}</div>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <h3 class="font-heading text-base tracking-tighter leading-5 mb-6 text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-14 xl:mb-36">
            @foreach ($data['items'] as $item)
            <li class="flex items-start leading-6 font-normal text-(--b-text) mb-3">
              <span>{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:w-auto text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
      </div>
      <div class="bg-(--b-surface) py-16 px-6 md:px-10 flex flex-col justify-between md:border-b border-(--b-text)/20 xl:border-b-0">
        <div>
          <div class="flex justify-between items-center mb-8">
            @if ($elements['note'] && filled($data['note']))
            <h3 class="font-heading text-6xl md:text-7xl leading-10 tracking-tight text-(--b-heading)">{{ $data['note'] }}</h3>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <div class="relative max-w-max">
              <span class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-(--b-background) text-3xl md:text-6xl">{{ $data['extra_text_5'] }}</span>
            </div>
            @endif
          </div>
          <div class="mb-14 flex items-center justify-between">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="font-heading text-3xl flex items-center">{{ $data['extra_text_6'] }}</div>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <div class="bg-(--b-background) rounded-4xl py-2 px-3 uppercase text-xs font-bold tracking-wider text-(--b-text)">{{ $data['extra_text_7'] }}</div>
            @endif
          </div>
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <h3 class="font-heading text-base tracking-tighter leading-5 mb-6 text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="mb-14 xl:mb-36">
            @foreach ($data['items_2'] as $item)
            <li class="flex items-start leading-6 font-normal text-(--b-text) mb-3">
              <span>{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:w-auto text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
        @endif
      </div>
      @foreach ($data['plans'] as $item)
      <div class="py-16 px-6 md:px-10 flex flex-col justify-between">
        <div>
          <div class="flex justify-between items-center mb-8">
            <h3 class="font-heading text-6xl md:text-7xl leading-10 tracking-tight text-(--b-heading)">{{ $item['name'] }}</h3>
            <div class="relative max-w-max">
              <span class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-(--b-background) text-3xl md:text-6xl">{{ $item['text'] }}</span>
            </div>
          </div>
          <div class="font-heading text-3xl flex items-center mb-14">{{ $item['price'] }}</div>
          <h3 class="font-heading text-base tracking-tighter leading-5 mb-6 text-(--b-heading)">{{ $item['extra_text'] }}</h3>
          <ul class="mb-14 xl:mb-36">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-start leading-6 font-normal text-(--b-text) mb-3">
              <span>{{ $line }}</span>
            </li>
            @endforeach
            </ul>
        </div>
        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:w-auto text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
      </div>
      @endforeach
      </div>
  </div>
</div>
