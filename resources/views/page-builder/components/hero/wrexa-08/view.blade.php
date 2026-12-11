<div class="relative overflow-hidden overflow-x-clip">
  <div class="flex flex-wrap">
    <div class="w-full md:w-9/12 2xl:w-10/12 relative">
      <div class="container px-4 mx-auto relative">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full 2xl:w-1/2 px-4 mb-16 2xl:mb-0">
            <div class="max-w-sm lg:max-w-md 3xl:max-w-xl mx-auto">
              <h1 class="text-5xl sm:text-6xl lg:text-7xl 3xl:text-8xl text-(--b-heading) mb-32 sm:mb-96 relative">{{ $data['title'] }}</h1>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-8 sm:px-16 py-4 text-center font-medium'])
            </div>
          </div>
          @if ($elements['image'])
          <div class="w-full 2xl:w-1/2 px-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full max-w-md 2xl:max-w-xl mx-auto', 'placeholderClass' => 'block w-full max-w-md 2xl:max-w-xl mx-auto aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
