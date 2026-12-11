<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-20 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap xl:items-center -m-8 xl:-m-10">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 xl:w-auto p-8 xl:p-10">
        <span class="block overflow-hidden rounded-3xl">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full transform hover:scale-105 transition ease-in-out duration-1000', 'placeholderClass' => 'w-full transform hover:scale-105 transition ease-in-out duration-1000 aspect-[4/3]'])
        </span>
      </div>
      @endif
      <div class="w-full md:w-1/2 xl:flex-1 p-8 xl:p-10">
        <div class="md:max-w-xl">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="mb-11 pb-32 border-b">
            <h3 class="text-lg font-semibold md:max-w-lg text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          </div>
          @endif
          <div class="flex flex-wrap -m-8">
            @foreach ($data['benefits'] as $item)
            <div class="w-auto md:w-1/2 p-8">
              <div class="md:max-w-xs">
                <h3 class="mb-4 text-lg text-(--b-accent) font-semibold">{{ $item['title'] }}</h3>
                <p class="text-(--b-heading) font-medium">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
