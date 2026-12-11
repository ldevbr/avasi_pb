<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-12 lg:mb-20 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-around -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="border p-6 rounded-xl">
          <p class="mb-10 text-xl">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-6 h-12 w-12 object-cover object-top rounded-full', 'placeholderClass' => 'mb-6 h-12 w-12 object-cover object-top rounded-full size-10'])
          <p class="mb-2 text-2xl font-semibold font-heading">{{ $item['name'] }}</p>
          <p class="text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
