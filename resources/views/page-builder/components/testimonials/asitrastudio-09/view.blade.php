<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-4/12 px-4 order-last lg:order-first">
        <div>
          <span class="block mb-8 py-6 px-12 text-left rounded-3xl hover:bg-(--b-background) hover:shadow-lg transition duration-150 bg-(--b-background) shadow-lg">
            <div class="flex items-center">
              <div>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="block mb-1 text-(--b-heading)">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="block text-sm text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
            </div>
          </span>
          <span class="block mb-8 py-6 px-12 text-left rounded-3xl hover:bg-(--b-background) hover:shadow-lg transition duration-150">
            <div class="flex items-center">
              <div>
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="block mb-1 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="block text-sm text-(--b-text)">{{ $data['extra_text_3'] }}</span>
                @endif
              </div>
            </div>
          </span>
          <span class="block py-6 px-12 text-left rounded-3xl hover:bg-(--b-background) hover:shadow-lg transition duration-150">
            <div class="flex items-center">
              <div>
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="block mb-1 text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
                @endif
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <span class="block text-sm text-(--b-text)">{{ $data['extra_text_5'] }}</span>
                @endif
              </div>
            </div>
          </span>
        </div>
      </div>
      <div class="w-full lg:w-8/12 px-4">
        <div class="max-w-xl lg:max-w-lg xl:max-w-3xl lg:ml-auto pt-8">
            @foreach ($data['testimonials'] as $item)
            <div>
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block mb-8', 'placeholderClass' => 'block mb-8 size-10 rounded-full'])
                <h3 class="text-2xl mb-5 text-(--b-heading)">{{ $item['name'] }}</h3>
                <p class="text-xl leading-normal mb-10">{{ $item['quote'] }}</p>
            </div>
            @endforeach
            </div>
      </div>
    </div>
  </div>
</div>
