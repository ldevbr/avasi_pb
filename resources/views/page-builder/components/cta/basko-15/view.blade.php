<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative overflow-hidden rounded-2xl">
      <div class="flex flex-wrap">
        <div class="w-full md:w-1/2">
          <div class="flex flex-col justify-between p-12 h-full">
            <div class="mb-12">
              <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="self-end w-full md:w-1/2 md:pt-16">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'md:ml-auto rounded-tl-2xl transform hover:scale-105 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
