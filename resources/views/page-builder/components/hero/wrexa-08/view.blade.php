<div class="relative overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="w-full md:w-9/12 2xl:w-10/12 relative">
      <div class="pb-container relative">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full 2xl:w-1/2 px-4 mb-16 2xl:mb-0">
            <div class="max-w-sm lg:max-w-md mx-auto">
              <h1 class="pb-display text-(--b-heading) mb-32 sm:mb-96 relative">{{ $data['title'] }}</h1>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
            </div>
          </div>
          @if ($elements['image'])
          <div class="w-full 2xl:w-1/2 px-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full max-w-md 2xl:max-w-xl mx-auto aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
