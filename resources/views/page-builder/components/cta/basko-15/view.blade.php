<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative overflow-hidden rounded-2xl">
      <div class="flex flex-wrap">
        <div class="w-full md:w-1/2">
          <div class="flex flex-col justify-between p-12 h-full">
            <div class="mb-12">
              <h2 class="font-heading mb-6 text-6xl text-(--b-button-text) tracking-tighter">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-button-text) tracking-tight">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])</div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="self-end w-full md:w-1/2 md:pt-16">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'md:ml-auto rounded-tl-2xl transform hover:scale-105 transition duration-500 w-full', 'placeholderClass' => 'md:ml-auto rounded-tl-2xl transform hover:scale-105 transition duration-500 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
