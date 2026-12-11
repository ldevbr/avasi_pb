<div class="relative overflow-y-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden lg:block absolute top-0 left-0 w-2/5 h-screen object-cover', 'placeholderClass' => 'hidden lg:block absolute top-0 left-0 w-2/5 h-screen object-cover'])
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="w-full lg:w-3/5 lg:pl-16 ml-auto">
      <div class="mb-20">
        <div class="mt-10 lg:mt-20 lg:max-w-md">
          <h2 class="mb-8 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="flex flex-wrap">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 mr-4 text-sm font-bold leading-loose'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 text-sm font-bold leading-loose border'])
          @endif
        </div>
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="flex flex-wrap items-center justify-center -mx-2">
        @foreach ($data['logos'] as $item)
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'inline-block h-5', 'placeholderClass' => 'inline-block h-5 h-8 w-28'])
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
