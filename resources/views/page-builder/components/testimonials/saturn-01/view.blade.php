<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-lg lg:max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md xl:max-w-xl">
            <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto">
            <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4 items-center">
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="lg:max-w-md xl:max-w-lg">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg">
            @if ($elements['image_2'])
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block mb-8 w-full', 'placeholderClass' => 'block mb-8 w-full aspect-[4/3]'])
            @endif
            @foreach ($data['testimonials'] as $item)
            <div>
                <p class="text-2xl font-semibold text-(--b-heading) mb-5">{{ $item['quote'] }}</p>
                <span class="block text-(--b-heading) font-semibold mb-1">{{ $item['name'] }}</span>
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
