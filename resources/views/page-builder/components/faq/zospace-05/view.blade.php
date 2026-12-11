<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden lg:block absolute z-10 top-0 bottom-0 h-full w-2/6 object-cover', 'placeholderClass' => 'hidden lg:block absolute z-10 top-0 bottom-0 h-full w-2/6 object-cover'])
  @endif
  <div class="relative w-full lg:w-4/6 ml-auto pl-4 lg:pl-24 pr-4 pt-20">
    <div class="mb-20">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 text-7xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-4xl">
      <ul>
        <li class="mb-4 px-4 lg:px-12 py-8 bg-(--b-surface) rounded-2xl">
          <span class="flex w-full text-left">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-auto mr-8">
              <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-(--b-heading) rounded-full text-(--b-background)">{{ $data['subtitle'] }}</span>
            </div>
            @endif
            <div class="w-full mt-3">
              <div class="flex items-center justify-between">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h3 class="text-xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                @endif
                <span class="ml-4">
                    <span class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewbox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div class="overflow-hidden h-0 duration-500">
                  <div class="mt-6 border-l-2 border-(--b-text)/20 pl-10">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="mb-5 text-xl text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                    @endif
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="mb-2 text-lg text-(--b-text)">
                      <span class="inline-block mr-6 h-2 w-2 rounded-full bg-(--b-accent)"></span>
                      <span>{{ $item['text'] }}</span>
                    </p>
                    @endforeach
                    @endif
                    </div>
              </div>
            </div>
          </span>
        </li>
        @foreach ($data['questions'] as $item)
        <li class="mb-4 px-4 lg:px-12 py-8 bg-(--b-surface) rounded-2xl">
          <span class="flex w-full text-left">
            <div class="w-auto mr-8">
              <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-(--b-heading) rounded-full text-(--b-background)">{{ $item['question'] }}</span>
            </div>
            <div class="w-full mt-3">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-(--b-heading)">{{ $item['extra_text'] }}</h3>
                <span class="ml-4">
                    <span class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewbox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div class="overflow-hidden h-0 duration-500">
                  <div class="mt-6 border-l-2 border-(--b-text)/20 pl-10">
                    <p class="text-xl text-(--b-text)">{{ $item['answer'] }}</p>
                  </div>
              </div>
            </div>
          </span>
        </li>
        @endforeach
        </ul>
    </div>
  </div>
</div>
