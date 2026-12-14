<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto text-center mb-16">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 p-3">
        <div class="pb-card flex flex-col justify-between p-9 h-full bg-(--b-heading) transform hover:-translate-y-2 transition duration-500 text-(--b-background)">
          <div class="mb-8">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-12 size-12'])
            <p class="pb-quote text-(--b-background)">{{ $item['quote'] }}</p>
          </div>
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-auto p-1.5">
              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'size-12'])
            </div>
            <div class="w-auto p-1.5">
              <h3 class="pb-heading text-(--b-background)">{{ $item['name'] }}</h3>
              <span class="text-sm text-(--b-background)/70">{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
