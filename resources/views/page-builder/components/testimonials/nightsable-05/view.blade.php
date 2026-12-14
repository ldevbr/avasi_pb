<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-5">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-5">
        <div class="pb-card px-9 py-10 h-full border border-(--b-text)/30">
          <h3 class="pb-quote mb-6 text-(--b-heading)">{{ $item['quote'] }}</h3>
          <div class="flex flex-wrap -m-3">
            <div class="w-auto p-3">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
            </div>
            <div class="flex-1 p-3">
              <h4 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h4>
              <span class="text-sm inline-block text-(--b-heading)">{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
