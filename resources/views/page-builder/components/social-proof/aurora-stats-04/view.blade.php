<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-5/12 xl:w-1/2 px-4 mb-10 lg:mb-0">
        <div class="max-w-md">
          <h3 class="font-heading tracking-tight text-4xl md:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full lg:w-7/12 xl:w-1/2 px-4">
        <div class="pt-10 lg:pt-0 lg:pl-10 border-t lg:border-t-0 lg:border-l border-(--b-text)/20">
          <div class="flex flex-wrap -mx-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full sm:w-1/2 px-4 mb-10">
              <div class="text-center sm:text-left">
                <span class="block mb-3 text-4xl font-bold text-(--b-heading)">{{ $item['value'] }}</span>
                <span class="text-lg text-(--b-heading)">{{ $item['label'] }}</span>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
