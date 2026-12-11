<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="max-w-2xl mx-auto mb-16 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block mb-5 text-sm font-black text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="text-3xl sm:text-4xl font-black mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg font-bold">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['testimonials'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="max-w-md mx-auto h-full p-8 bg-(--b-heading) border-2 border-(--b-background)/20 rounded-md shadow-sm text-(--b-background)">
            <p class="text-lg font-bold text-(--b-background) mb-8">{{ $item['quote'] }}</p>
            <div>
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-12 h-12 mb-3 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid', 'placeholderClass' => 'w-12 h-12 mb-3 rounded-full border-2 border-(--b-text)/20 shadow-sm img-fluid size-10'])
              <h5 class="text-xl font-black text-(--b-background) mb-1">{{ $item['name'] }}</h5>
              <span class="font-bold text-(--b-background)">{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
