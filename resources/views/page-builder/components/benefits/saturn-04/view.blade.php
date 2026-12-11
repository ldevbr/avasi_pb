<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-2/3 xl:w-1/2 px-4 mb-12 lg:mb-0">
          <div>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/3 xl:w-1/2 px-4">
          <div class="max-w-sm lg:ml-auto">
            <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap -mx-4">
        @if ($elements['image'])
        <div class="w-full xl:w-1/2 px-4 mb-8 xl:mb-0">
          <div class="relative h-100 md:h-125">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block h-full w-full rounded-3xl object-cover', 'placeholderClass' => 'block h-full w-full rounded-3xl object-cover'])
          </div>
        </div>
        @endif
        <div class="w-full xl:w-1/2 px-4">
          <div class="flex flex-wrap h-full -mx-4">
            <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
              <div class="flex flex-col h-full">
                <span class="relative block h-full mb-7 pt-8 px-8 pb-5 rounded-3xl bg-(--b-accent)/10 hover:bg-(--b-accent)/10 transition duration-200">
                  <div class="flex flex-col h-full justify-between max-w-sm pr-16">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="text-sm text-(--b-heading) mb-10 md:mb-6">{{ $data['extra_text'] }}</p>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <span class="text-3xl font-semibold text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                    @endif
                  </div>
                </span>
                <span class="relative block h-full pt-8 px-8 pb-5 rounded-3xl bg-(--b-accent)/10 hover:bg-(--b-accent)/10 transition duration-200">
                  <div class="flex flex-col h-full justify-between max-w-sm pr-16">
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="text-sm text-(--b-heading) mb-10 md:mb-6">{{ $data['extra_text_3'] }}</p>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <span class="text-3xl font-semibold text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
                    @endif
                  </div>
                </span>
              </div>
            </div>
            <div class="w-full md:w-1/2 px-4">
              <span class="relative block h-full pt-8 px-8 pb-5 rounded-3xl bg-(--b-accent)/10 hover:bg-(--b-accent)/10 transition duration-200">
                <div class="flex h-full flex-col items-start justify-between max-w-sm pr-16">
                  @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                  <p class="text-sm text-(--b-heading) mb-10 md:mb-6">{{ $data['extra_text_5'] }}</p>
                  @endif
                  @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                  <span class="text-3xl font-semibold text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
                  @endif
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
