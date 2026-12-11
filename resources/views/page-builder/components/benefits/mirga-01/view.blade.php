<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-12 md:mb-28 max-w-3xl">
      <h1 class="relative text-6xl sm:text-9xl xl:text-9xl max-w-xl xl:max-w-3xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -m-3 mb-16">
      <div class="w-full md:w-1/2 p-3">
        <div class="relative overflow-hidden">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-4xl w-full object-cover', 'placeholderClass' => 'rounded-4xl w-full object-cover aspect-[4/3]'])
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="absolute bottom-0 left-0 px-14 pb-16 text-xl text-(--b-background) font-semibold tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image_2'])
      <div class="w-full md:w-1/2 p-3">
        <div class="relative overflow-hidden">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-4xl w-full object-cover', 'placeholderClass' => 'rounded-4xl w-full object-cover aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap justify-center">
      <div class="w-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl'])</div>
    </div>
  </div>
</div>
