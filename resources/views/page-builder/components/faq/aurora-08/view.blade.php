<div class="relative overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="relative w-full md:w-5/12 pb-52 sm:pb-64 md:pb-80 xl:pb-112 pt-12 md:pt-28 px-6 lg:pr-10 bg-radial-dark-green">
      <div class="mx-auto max-w-md">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-flex items-center h-6 mb-6 px-2 text-sm font-medium text-(--b-heading) bg-(--b-surface) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
    <div class="w-full md:w-7/12 px-6 py-28 md:pl-12 xl:pl-24 bg-(--b-background)">
      <div class="max-w-lg mx-auto lg:mx-0 lg:max-w-xl">
        <div>
          @foreach ($data['questions'] as $item)
          <div class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-(--b-text)/20 focus:outline-hidden">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-(--b-heading)">{{ $item['question'] }}</h6>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-(--b-text)">{{ $item['answer'] }}</p>
              </div>
            </div>
            <span class="inline-block transform">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
