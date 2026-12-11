<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden lg:block absolute z-10 top-0 left-0 w-2/6 h-full object-cover', 'placeholderClass' => 'hidden lg:block absolute z-10 top-0 left-0 w-2/6 h-full object-cover'])
  @endif
  <div class="relative w-full lg:w-4/6 ml-auto pl-4 lg:pl-24 pr-4 pt-20">
    <div class="mb-20">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-7xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-4xl">
      <div class="flex flex-wrap -m-2">
        <div class="w-full md:w-1/2 p-2">
          @foreach ($data['questions'] as $item)
          <div class="mb-4 py-10 px-8 bg-(--b-surface) rounded-xl">
            <span class="flex flex-wrap -mx-1 w-full text-left">
              <div class="w-1/4 px-1">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-(--b-heading) rounded-full text-(--b-background)">{{ $item['question'] }}</span>
                <div class="overflow-hidden h-0 duration-500">
                    <div class="mt-8 ml-6 inline-block lg:h-20 w-px bg-(--b-surface)"></div>
                </div>
              </div>
              <div class="w-3/4 px-1">
                <div class="flex items-center">
                  <h3 class="text-xl text-(--b-heading) font-bold">{{ $item['extra_text'] }}</h3>
                  <span class="pl-4">
                    <span class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewbox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                  </span>
                </div>
                <div class="overflow-hidden h-0 duration-500">
                    <div class="w-full mt-8 pr-4">
                      <p class="text-lg text-(--b-text)">{{ $item['answer'] }}</p>
                    </div>
                </div>
              </div>
            </span>
          </div>
          @endforeach
          </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="w-full md:w-1/2 p-2">
          <div>
            @foreach ($data['stats'] as $item)
            <div class="mb-4 py-10 px-8 bg-(--b-surface) rounded-xl">
              <span class="flex flex-wrap items-center -mx-1 w-full text-left">
                <div class="w-1/4 px-1">
                  <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-(--b-heading) rounded-full text-(--b-background)">{{ $item['value'] }}</span>
                  <div class="overflow-hidden h-0 duration-500">
                      <div class="mt-8 ml-6 h-20 w-px bg-(--b-surface)"></div>
                  </div>
                </div>
                <div class="w-3/4 px-1">
                  <div class="flex items-center">
                    <h3 class="text-xl text-(--b-heading) font-bold">{{ $item['label'] }}</h3>
                    <span class="pl-4">
                        <span class="inline-block transform">
                          <svg class="w-4 h-4" width="18" height="10" viewbox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                          </svg>
                        </span>
                    </span>
                  </div>
                  <div class="overflow-hidden h-0 duration-500">
                      <div class="w-full mt-8 pr-4">
                        <p class="text-lg text-(--b-text)">{{ $item['extra_text'] }}</p>
                      </div>
                  </div>
                </div>
              </span>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
      <div class="mt-12 text-right">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-4 px-12 border font-bold'])</div>
    </div>
  </div>
</div>
