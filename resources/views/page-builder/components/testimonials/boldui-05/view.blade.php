<div class="overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4 mb-20">
    <div class="relative z-10 flex flex-wrap justify-center items-center">
      <div class="shrink-0 order-first inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52">
      </div>
      <div class="w-full lg:max-w-xl text-center mx-auto">
        <div class="overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['image'])
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-40 h-40 mx-auto mb-10', 'placeholderClass' => 'w-40 h-40 mx-auto mb-10'])
                    @endif
                    <h2 class="mb-8 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
                    @foreach ($data['testimonials'] as $item)
                    <p class="mb-10 text-lg text-(--b-text)">{{ $item['quote'] }}</p>
                    @endforeach
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h3 class="text-lg text-(--b-heading) font-heading mb-1">{{ $data['subtitle'] }}</h3>
                    @endif
                    </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['image_2'])
                    @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-40 h-40 mx-auto mb-10', 'placeholderClass' => 'w-40 h-40 mx-auto mb-10'])
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="mb-8 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="mb-10 text-lg text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h3 class="text-lg text-(--b-heading) font-heading mb-1">{{ $data['extra_text_2'] }}</h3>
                    @endif
                    </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    @if ($elements['image_3'])
                    @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-40 h-40 mx-auto mb-10', 'placeholderClass' => 'w-40 h-40 mx-auto mb-10'])
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="mb-8 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_3'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="mb-10 text-lg text-(--b-text)">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <h3 class="text-lg text-(--b-heading) font-heading mb-1">{{ $data['extra_text_4'] }}</h3>
                    @endif
                    </div>
            </div>
        </div>
      </div>
      <div class="shrink-0 order-first lg:order-last inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52">
      </div>
    </div>
  </div>
</div>
