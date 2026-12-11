<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mb-20">
      <h1 class="text-4xl md:text-5xl lg:text-6xl mb-6 font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-10">
      @foreach ($data['questions'] as $item)
      <div class="w-full lg:w-1/2 px-4 mb-10">
        <div class="max-w-md">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mb-6 w-full', 'placeholderClass' => 'block mb-6 w-full aspect-[4/3]'])
          <h5 class="mb-6 text-xl font-heading text-(--b-heading)">{{ $item['question'] }}</h5>
          <p class="leading-8 text-(--b-text)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="mt-16 relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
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
