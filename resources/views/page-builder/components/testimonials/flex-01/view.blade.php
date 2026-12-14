<div class="overflow-x-clip">
  <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="pb-container">
    @foreach ($data['testimonials'] as $item)
    <div>
      <div class="pb-container relative pb-6 mb-10 text-center">
        <div class="relative">
          <span class="pb-heading inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 uppercase rounded-full">{{ $item['name'] }}</span>
          <h2 class="pb-quote text-(--b-heading)">{{ $item['quote'] }}</h2>
        </div>
      </div>
      <div class="text-center mb-8">
        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-24 h-24 mx-auto mb-6 rounded-full'])
        <h3 class="mb-2 text-(--b-heading)">{{ $item['role'] }}</h3>
        <span class="text-(--b-text)">{{ $item['text'] }}</span>
      </div>
    </div>
    @endforeach
    <div class="flex justify-center items-center gap-3">
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
    </div>
  </div>
</div>
