<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-12 lg:mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm text-(--b-background) font-bold uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-around -m-4">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="bg-(--b-surface) p-6 rounded-lg">
          <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-2 h-12 w-12 object-cover rounded-full', 'placeholderClass' => 'mb-2 h-12 w-12 object-cover rounded-full size-10'])
          <p class="text-2xl font-bold font-heading">{{ $item['name'] }}</p>
          <p class="text-lg text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
