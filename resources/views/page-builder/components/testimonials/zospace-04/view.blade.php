<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/6 px-4 text-right">
        <span class="hidden lg:inline-flex items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="14" viewbox="0 0 7 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.84708 12.115C7.05097 12.3207 7.05097 12.6512 6.84708 12.8554C6.64319 13.0596 6.31377 13.0603 6.10987 12.8554L0.152917 6.87493C-0.0509739 6.67074 -0.0509738 6.34026 0.152917 6.13456L6.10988 0.154119C6.31377 -0.0500693 6.64319 -0.0500693 6.84708 0.154119C7.05097 0.359063 7.05097 0.690301 6.84708 0.894489L1.4143 6.50512L6.84708 12.115Z" fill="white"></path>
          </svg>
        </span>
        <div class="lg:hidden text-center mb-10">
          <span class="inline-flex items-center justify-center w-14 h-14 mx-1 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
            <svg width="7" height="14" viewbox="0 0 7 14" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.84708 12.115C7.05097 12.3207 7.05097 12.6512 6.84708 12.8554C6.64319 13.0596 6.31377 13.0603 6.10987 12.8554L0.152917 6.87493C-0.0509739 6.67074 -0.0509738 6.34026 0.152917 6.13456L6.10988 0.154119C6.31377 -0.0500693 6.64319 -0.0500693 6.84708 0.154119C7.05097 0.359063 7.05097 0.690301 6.84708 0.894489L1.4143 6.50512L6.84708 12.115Z" fill="white"></path>
            </svg>
          </span>
          <span class="inline-flex items-center justify-center w-14 h-14 mx-1 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
            <svg width="7" height="13" viewbox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.15292 0.901511C-0.0509709 0.696057 -0.0509709 0.365972 0.15292 0.16203C0.356811 -0.0419136 0.686232 -0.0426689 0.890123 0.16203L6.84708 6.13528C7.05097 6.33923 7.05097 6.66931 6.84708 6.87476L0.890121 12.848C0.686231 13.052 0.35681 13.052 0.152919 12.848C-0.050972 12.6433 -0.0509719 12.3125 0.152919 12.1085L5.5857 6.50465L0.15292 0.901511Z" fill="white"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="w-full lg:w-4/6 px-4">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="relative text-center mb-14">
                      <div class="relative">
                        <span class="pb-heading text-(--b-accent)">{{ $item['name'] }}</span>
                        <h2 class="mt-24 mb-16 text-(--b-heading)">{{ $item['role'] }}</h2>
                      </div>
                      <div class="max-w-xl mx-auto">
                        <p class="mb-8 text-(--b-heading)">{{ $item['text'] }}</p>
                        <p class="pb-quote text-(--b-heading)">{{ $item['quote'] }}</p>
                      </div>
                    </div>
                    <div class="flex -mx-4 items-center justify-center">
                        <div class="px-4">
                          @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-30 h-40 rounded-full'])
                        </div>
                        <div class="px-4">
                          <div class="flex mb-4">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'role' => 'avatar', 'frame' => 'mr-1 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'role' => 'avatar', 'frame' => 'size-12'])
                          </div>
                          <div>
                            <h3 class="mb-1 text-(--b-heading)">{{ $item['text_2'] }}</h3>
                            <p class="text-(--b-heading)">{{ $item['text_3'] }}</p>
                          </div>
                        </div>
                      </div>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      <div class="w-full lg:w-1/6 px-4">
        <span class="hidden lg:inline-flex items-center justify-center w-14 h-14 bg-(--b-accent) hover:bg-(--b-accent) rounded-full">
          <svg width="7" height="13" viewbox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.15292 0.901511C-0.0509709 0.696057 -0.0509709 0.365972 0.15292 0.16203C0.356811 -0.0419136 0.686232 -0.0426689 0.890123 0.16203L6.84708 6.13528C7.05097 6.33923 7.05097 6.66931 6.84708 6.87476L0.890121 12.848C0.686231 13.052 0.35681 13.052 0.152919 12.848C-0.050972 12.6433 -0.0509719 12.3125 0.152919 12.1085L5.5857 6.50465L0.15292 0.901511Z" fill="white"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
