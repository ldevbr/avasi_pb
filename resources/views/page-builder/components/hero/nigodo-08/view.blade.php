<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-5xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-xl md:text-2xl font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="max-w-4xl mx-auto text-3xl sm:text-4xl lg:text-5xl font-extrabold font-heading mt-1 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl md:text-2xl font-extrabold leading-8 mb-12">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-wrap mb-20 justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 md:mb-0 md:mr-4 py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])
        @endif
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full h-128 lg:h-140 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg', 'placeholderClass' => 'block w-full h-128 lg:h-140 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg'])
      @endif
    </div>
  </div>
</div>
