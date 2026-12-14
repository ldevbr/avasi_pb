<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-10">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full lg:w-1/2 px-10 pb-16 lg:border-b lg:border-r border-(--b-text)/20">
        <div class="flex flex-wrap">
          <div class="w-full lg:w-1/3 mb-8 lg:mb-0">
            <div class="relative w-28 h-28 mr-10">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-full h-full rounded-full'])
            </div>
          </div>
          <div class="w-full lg:w-2/3">
            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
            <p class="mb-8">{{ $item['role'] }}</p>
            <p class="pb-quote mb-8 lg:mb-14 text-(--b-text)">{{ $item['quote'] }}</p>
            <div class="flex mb-4">
              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
              @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
              @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
              @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
              @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'role' => 'avatar', 'frame' => 'size-12'])
            </div>
            <h4 class="mb-1 text-(--b-heading)">{{ $item['text'] }}</h4>
            <p>{{ $item['text_2'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
