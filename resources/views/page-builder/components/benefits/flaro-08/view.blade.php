<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="mb-9 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-10 text-lg text-(--b-heading) font-medium leading-relaxed md:max-w-md">{{ $data['subtitle'] }}</p>
        @endif
        <div class="mb-11 md:inline-block rounded-xl shadow-2xl">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border ease-in-out'])
        </div>
        <div class="flex flex-wrap -m-2">
          @if ($elements['image'])
          <div class="w-auto p-2">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="flex-1 p-2">
            <p class="text-(--b-text) font-medium md:max-w-sm">{{ $data['extra_text'] }}</p>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['image_2'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'transform hover:-translate-x-16 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'transform hover:-translate-x-16 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
