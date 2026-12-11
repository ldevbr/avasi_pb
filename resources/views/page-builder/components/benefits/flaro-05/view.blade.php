<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="xl:pt-12">
          <h2 class="mb-7 text-6xl md:text-7xl text-(--b-heading) font-bold tracking-px-n leading-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-heading)/80">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="flex flex-wrap justify-center">
          <div class="relative inline-block rounded-3xl overflow-hidden shadow-2xl transform hover:-translate-y-16 transition ease-in-out duration-1000">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
        </div>
      </div>
      @endif
      <div class="w-full md:w-1/2 lg:w-1/3 p-8">
        <div class="flex flex-wrap h-full xl:pb-12">
          <div class="flex flex-wrap self-end -m-10">
            @foreach ($data['benefits'] as $item)
            <div class="w-full p-10">
              <div class="md:max-w-sm">
                <h3 class="mb-5 text-2xl text-(--b-heading) font-bold leading-snug">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading)/70 font-medium leading-relaxed">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            <div class="w-full px-10">
              <div class="h-px bg-(--b-accent)"></div>
            </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
