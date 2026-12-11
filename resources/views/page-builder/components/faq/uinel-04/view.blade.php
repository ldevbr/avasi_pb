<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="block mb-9 uppercase tracking-widest text-xs leading-4">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mb-20 xl:mb-44 font-heading text-9xl md:text-9xl xl:text-9xl leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex mb-20 xl:mb-40 -m-1 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
      @foreach ($data['questions'] as $item)
      <div class="shrink-0 md:max-w-sm w-full p-1 snap-start">
          <div class="relative py-9 px-16 h-full bg-(--b-heading) rounded-3xl text-(--b-background)">
              <h3 class="font-heading text-3xl xl:text-6xl leading-tighter text-(--b-heading)">{{ $item['question'] }}</h3>
              <div class="overflow-hidden max-h-0 duration-500">
                  <p class="text-lg text-left font-normal leading-6 mt-5">{{ $item['answer'] }}</p>
              </div>
          </div>
      </div>
      @endforeach
      </div>
    <div class="relative flex flex-wrap justify-center">
      <div class="flex items-center mx-auto w-full md:w-1/2 xl:w-full max-w-max">
        <span class="mr-4 lg:mr-8 xl:mr-24">
        </span>
        <div class="flex mx-auto w-56 lg:w-96 h-px bg-(--b-heading) text-(--b-background)">
            <span class="bg-(--b-heading)/10"></span>
        </div>
        <span class="ml-4 lg:ml-8 xl:ml-24">
        </span>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="xl:absolute xl:top-0 xl:right-0 xl:transform xl:-translate-y-1/2 inline-block mt-10 sm:mt-0 hover:text-(--b-background)">
        <div class="relative py-5 px-16">
          <span class="relative z-10 font-heading text-xl">{{ $data['subtitle'] }}</span>
        </div>
      </span>
      @endif
    </div>
  </div>
</div>
