<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <h2 class="pb-title mb-16 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card p-6 h-full bg-(--b-background)/60 border">
          <div class="flex flex-col justify-between h-full">
            <div class="mb-5 block">
              <div class="flex flex-wrap mb-4 -m-2">
                <div class="w-auto p-2">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
                </div>
                <div class="w-auto p-2">
                  <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                  <p class="text-(--b-text) uppercase">{{ $item['role'] }}</p>
                </div>
              </div>
              <p class="pb-quote">{{ $item['quote'] }}</p>
            </div>
            <div class="block">
              <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
