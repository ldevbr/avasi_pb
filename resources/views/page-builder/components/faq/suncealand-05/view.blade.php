<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
        <div class="sm:max-w-sm">
          <div class="inline-flex px-5 py-2 items-center mb-8 bg-(--b-accent)/10 rounded-full">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="pb-title mb-18 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-18">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="pb-card group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                <span class="uppercase">{{ $data['extra_text'] }}</span>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="lg:max-w-lg xl:max-w-3xl lg:ml-auto lg:pt-52">
          @foreach ($data['questions'] as $item)
          <div class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
              <div class="max-w-lg pr-4 snap-start">
                <h4 class="pb-heading relative inline-block text-(--b-heading)">
                  <span class="pb-heading relative z-10">{{ $item['question'] }}</span>
                </h4>
                <div class="duration-500">
                    <p class="group-hover:block mt-5">{{ $item['answer'] }}</p>
                </div>
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full snap-start">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
