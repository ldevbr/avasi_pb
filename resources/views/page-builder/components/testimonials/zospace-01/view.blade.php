<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="text-center mb-20 lg:mb-32">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mt-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="overflow-hidden">
        <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 w-full p-10 snap-start">
                <div class="relative flex flex-wrap -mx-5 mb-20">
                  <div class="w-full lg:w-1/2 px-5 mb-12 lg:mb-0">
                    <div class="flex -mx-4 lg:mx-0">
                      <div class="w-1/3 px-4">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-30 h-40 mx-auto rounded-full'])
                      </div>
                      <div class="w-2/3 px-4">
                        <div class="pb-card relative inline-block mb-8 p-10 bg-(--b-surface)">
                          <p class="pb-quote mb-8 text-(--b-heading)">{{ $item['quote'] }}</p>
                          <div class="flex mb-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'role' => 'avatar', 'frame' => 'size-12'])
                          </div>
                          <h3 class="pb-heading mb-1 text-(--b-heading)">{{ $item['name'] }}</h3>
                          <p class="text-(--b-heading)">{{ $item['role'] }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 px-5">
                    <div class="flex -mx-4 lg:mx-0">
                      <div class="w-1/3 px-4">
                        @include('page-builder.partials.image', ['image' => $item['avatar_7'], 'role' => 'avatar', 'frame' => 'w-30 h-40 mx-auto rounded-full'])
                      </div>
                      <div class="w-2/3 px-4">
                        <div class="pb-card relative inline-block mb-8 p-10 bg-(--b-surface)">
                          <p class="mb-8 text-(--b-heading)">{{ $item['text'] }}</p>
                          <div class="flex mb-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar_8'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_9'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_10'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_11'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_12'], 'role' => 'avatar', 'frame' => 'size-12'])
                          </div>
                          <h3 class="mb-1 text-(--b-heading)">{{ $item['text_2'] }}</h3>
                          <p class="text-(--b-heading)">{{ $item['text_3'] }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            @endforeach
            </div>
      </div>
      <div class="text-center">
        <span class="inline-flex mr-2 items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="14" viewbox="0 0 7 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.84708 12.115C7.05097 12.3207 7.05097 12.6512 6.84708 12.8554C6.64319 13.0596 6.31377 13.0603 6.10987 12.8554L0.152917 6.87493C-0.0509739 6.67074 -0.0509738 6.34026 0.152917 6.13456L6.10988 0.154119C6.31377 -0.0500693 6.64319 -0.0500693 6.84708 0.154119C7.05097 0.359063 7.05097 0.690301 6.84708 0.894489L1.4143 6.50512L6.84708 12.115Z" fill="white"></path>
          </svg>
        </span>
        <span class="inline-flex items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="13" viewbox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.15292 0.901511C-0.0509709 0.696057 -0.0509709 0.365972 0.15292 0.16203C0.356811 -0.0419136 0.686232 -0.0426689 0.890123 0.16203L6.84708 6.13528C7.05097 6.33923 7.05097 6.66931 6.84708 6.87476L0.890121 12.848C0.686231 13.052 0.35681 13.052 0.152919 12.848C-0.050972 12.6433 -0.0509719 12.3125 0.152919 12.1085L5.5857 6.50465L0.15292 0.901511Z" fill="white"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
