<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6 md:pb-0">
        <div class="h-full md:max-w-md">
          <div class="flex flex-wrap h-full -m-6">
            <div class="w-full p-6">
              <h2 class="mb-5 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="w-full self-end p-6 md:pb-0"><span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="mb-1">{{ $data['extra_text'] }}</p>
                @endif
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px bg-gradient-cyan transition ease-in-out duration-500"></div></span></div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:max-w-lg md:mx-auto">
          @foreach ($data['questions'] as $item)
          <div class="w-full lg:w-auto">
            <div class="pb-7">
              <h3 class="mb-4 font-heading font-medium text-2xl text-(--b-heading)">{{ $item['question'] }}</h3>
              <p class="mb-7 text-(--b-heading) text-base">{{ $item['answer'] }}</p>
              <div class="h-0.5 bg-gradient-cyan"></div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
