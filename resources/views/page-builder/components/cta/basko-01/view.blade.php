<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="overflow-hidden rounded-xl">
      <div class="flex flex-wrap">
        @if ($elements['image'])
        <div class="w-full md:w-1/2">
          <div class="relative h-full overflow-hidden">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover transform hover:scale-105 transition duration-500', 'placeholderClass' => 'w-full h-full object-cover transform hover:scale-105 transition duration-500'])
          </div>
        </div>
        @endif
        <div class="flex-1 md:w-1/2">
          <div class="p-10 flex flex-col justify-between h-full bg-(--b-background)">
            <div class="mb-12">
              <h2 class="font-heading mb-8 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
            </div>
            <div>
              @if ($elements['note'] && filled($data['note']))
              <h3 class="mb-3 text-3xl font-semibold text-(--b-heading)">{{ $data['note'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-(--b-text) tracking-tight">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
