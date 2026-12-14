<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow block mb-9">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-20 xl:mb-44 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex mb-20 xl:mb-40 -m-1 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        @foreach ($data['questions'] as $item)
        <div class="shrink-0 md:max-w-sm w-full p-1 snap-start">
            <div class="pb-card relative py-9 px-16 h-full bg-(--b-background)">
                <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
                <div class="duration-500">
                    <p class="text-left mt-5">{{ $item['answer'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        </div>
      <div class="relative flex flex-wrap justify-center">
        <div class="flex items-center mx-auto w-full md:w-1/2 xl:w-full max-w-max">
          <span class="mr-4 lg:mr-8 xl:mr-24">
          </span>
          <div class="flex mx-auto w-56 lg:w-96 h-px bg-(--b-surface)">
              <span class="bg-(--b-accent)"></span>
          </div>
          <span class="ml-4 lg:ml-8 xl:ml-24">
          </span>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="xl:absolute xl:top-0 xl:right-0 xl:transform xl:-translate-y-1/2 inline-block mt-10 sm:mt-0 hover:text-(--b-text)">
          <div class="relative py-5 px-16">
            <span class="pb-lead relative z-10">{{ $data['subtitle'] }}</span>
          </div>
        </div>
        @endif
      </div>
  </div>
</div>
