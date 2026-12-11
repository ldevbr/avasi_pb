<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="container px-4 mx-auto relative">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h1 class="text-4xl md:text-5xl lg:text-6xl mb-6 font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @foreach ($data['questions'] as $item)
    <span class="px-6 md:px-12 py-8 bg-(--b-background) mb-6">
      <div class="flex -mx-4">
        <div class="w-auto md:w-3/4 lg:w-5/6 px-4">
          <h5 class="text-xl font-heading text-left text-(--b-heading)">{{ $item['question'] }}</h5>
          <div class="overflow-hidden h-0 duration-500">
              <p class="leading-8 text-(--b-text) mt-6 text-left">{{ $item['answer'] }}</p>
          </div>
        </div>
        <div class="shrink-0 w-12 md:w-1/4 lg:w-1/6 px-4 text-right">
            <span class="inline-block transform">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            </span>
        </div>
      </div>
    </span>
    @endforeach
    <div class="relative">
      @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
      <img src="{{ $background2Url }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
      @endif
      <div class="p-12 md:p-20 relative">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full lg:w-4/6 px-4 mb-6 lg:mb-0 text-center lg:text-left">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-3xl font-heading mb-2 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p>{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
          <div class="w-full lg:w-2/6 px-4 text-center lg:text-right">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-3 px-8 text-center font-bold transform'])</div>
        </div>
      </div>
    </div>
  </div>
</div>
