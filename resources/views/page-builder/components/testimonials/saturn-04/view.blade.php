<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg lg:max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md">
            <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg lg:ml-auto">
            <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      <div class="overflow-hidden">
          <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 h-full w-full p-5 snap-start">
                    <div class="flex flex-wrap mb-16 lg:mb-12 items-center">
                        <div class="relative w-full lg:w-1/2 pb-16 lg:pb-0 px-4 mb-12 lg:mb-0">
                          <div class="max-w-sm">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block mb-6', 'placeholderClass' => 'block mb-6 size-10 rounded-full'])
                            <h5 class="text-xl font-semibold text-(--b-heading) mb-10">{{ $item['name'] }}</h5>
                            <p class="text-lg text-(--b-text) mb-6">{{ $item['quote'] }}</p>
                            <div class="flex items-center">
                              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'block w-12 h-12 rounded-full', 'placeholderClass' => 'block w-12 h-12 rounded-full size-10'])
                              <div class="ml-4">
                                <span class="block font-semibold text-(--b-heading) leading-none mb-1">{{ $item['role'] }}</span>
                                <span class="block text-sm text-(--b-text)">{{ $item['text'] }}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <div class="max-w-sm lg:mx-auto">
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'class' => 'block mb-6', 'placeholderClass' => 'block mb-6 size-10 rounded-full'])
                            <h5 class="text-xl font-semibold text-(--b-heading) mb-10">{{ $item['text_2'] }}</h5>
                            <p class="text-lg text-(--b-text) mb-6">{{ $item['text_3'] }}</p>
                            <div class="flex items-center">
                              @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'class' => 'block w-12 h-12 rounded-full', 'placeholderClass' => 'block w-12 h-12 rounded-full size-10'])
                              <div class="ml-4">
                                <span class="block font-semibold text-(--b-heading) leading-none mb-1">{{ $item['text_4'] }}</span>
                                <span class="block text-sm text-(--b-text)">{{ $item['text_5'] }}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>
                @endforeach
                </div>
      </div>
      <div class="flex items-center justify-center">
      </div>
    </div>
  </div>
</div>
