<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container max-w-lg">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md">
            <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg lg:ml-auto">
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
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
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block mb-6 size-12'])
                            <h5 class="pb-heading text-(--b-heading) mb-10">{{ $item['name'] }}</h5>
                            <p class="pb-quote text-(--b-text) mb-6">{{ $item['quote'] }}</p>
                            <div class="flex items-center">
                              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'block w-12 h-12 rounded-full'])
                              <div class="ml-4">
                                <span class="block text-(--b-heading) mb-1">{{ $item['role'] }}</span>
                                <span class="text-sm block text-(--b-text)">{{ $item['text'] }}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <div class="max-w-sm lg:mx-auto">
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'block mb-6 size-12'])
                            <h5 class="text-(--b-heading) mb-10">{{ $item['text_2'] }}</h5>
                            <p class="text-(--b-text) mb-6">{{ $item['text_3'] }}</p>
                            <div class="flex items-center">
                              @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'block w-12 h-12 rounded-full'])
                              <div class="ml-4">
                                <span class="block text-(--b-heading) mb-1">{{ $item['text_4'] }}</span>
                                <span class="text-sm block text-(--b-text)">{{ $item['text_5'] }}</span>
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
