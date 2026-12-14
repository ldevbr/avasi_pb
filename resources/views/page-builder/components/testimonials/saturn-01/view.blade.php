<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container max-w-lg">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md xl:max-w-xl">
            <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto">
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4 items-center">
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="lg:max-w-md xl:max-w-lg">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg">
            @if ($elements['image_2'])
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block mb-8 w-full aspect-[4/3] max-h-[40rem]'])
            @endif
            @foreach ($data['testimonials'] as $item)
            <div>
                <p class="pb-quote text-(--b-heading) mb-5">{{ $item['quote'] }}</p>
                <span class="pb-heading block text-(--b-heading) mb-1">{{ $item['name'] }}</span>
                <span class="block text-(--b-text) mb-10">{{ $item['role'] }}</span>
            </div>
            @endforeach
            <div>
              <div class="inline-block mr-3 w-3 h-3 bg-(--b-accent) rounded-full cursor-pointer"></div>
              <div class="inline-block mr-3 w-3 h-3 bg-(--b-surface) rounded-full cursor-pointer"></div>
              <div class="inline-block mr-3 w-3 h-3 bg-(--b-surface) rounded-full cursor-pointer"></div>
              <div class="inline-block mr-3 w-3 h-3 bg-(--b-surface) rounded-full cursor-pointer"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
