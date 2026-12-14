<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-2/3 xl:w-1/2 px-4 mb-12 lg:mb-0">
          <div>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block py-1 px-3 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/3 xl:w-1/2 px-4">
          <div class="max-w-sm lg:ml-auto">
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @if ($elements['image'])
        <div class="w-full xl:w-1/2 px-4 mb-8 xl:mb-0">
          <div class="relative h-100 md:h-125">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block h-full w-full pb-media'])
          </div>
        </div>
        @endif
        <div class="w-full xl:w-1/2 px-4">
          <div class="flex flex-wrap h-full -mx-4">
            <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
              <div class="flex flex-col h-full">
                @foreach ($data['benefits'] as $item)
                <div class="pb-card relative block h-full mb-7 pt-8 px-8 pb-5 bg-(--b-accent)/10 hover:bg-(--b-accent)/10 transition duration-200">
                  <div class="flex flex-col h-full justify-between max-w-sm pr-16">
                    <p class="pb-heading text-(--b-heading) mb-10 md:mb-6">{{ $item['title'] }}</p>
                    <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                  </div>
                </div>
                @endforeach
                </div>
            </div>
            <div class="w-full md:w-1/2 px-4">
              <div class="pb-card relative block h-full pt-8 px-8 pb-5 bg-(--b-accent)/10 hover:bg-(--b-accent)/10 transition duration-200">
                <div class="flex h-full flex-col items-start justify-between max-w-sm pr-16">
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <p class="text-sm text-(--b-heading) mb-10 md:mb-6">{{ $data['extra_text'] }}</p>
                  @endif
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <span class="text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
