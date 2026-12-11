<div class="relative overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-12 text-4xl lg:text-5xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-3xl mx-auto mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative z-10 inline-block w-full md:w-auto mb-2 md:mb-0 py-4 px-8 mr-4 text-sm font-medium leading-normal'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary relative z-10 inline-block w-full md:w-auto py-4 px-8 mr-4 text-sm font-medium leading-normal border'])
      @endif
    </div>
    @if ($elements['image'])
    <div class="lg:absolute inset-x-0 max-w-3xl mx-auto px-4">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:absolute top-0 left-0 h-96 w-full md:mt-20 mx-auto rounded-lg object-cover', 'placeholderClass' => 'lg:absolute top-0 left-0 h-96 w-full md:mt-20 mx-auto rounded-lg object-cover'])
    </div>
    @endif
  </div>
</div>
