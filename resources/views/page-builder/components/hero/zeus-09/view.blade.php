<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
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
    @if ($elements['images'] && filled($data['images']))
    <div class="hidden md:block absolute inset-x-0 mt-24 -mx-4">
      <div class="flex">
        @foreach ($data['images'] as $item)
        <div class="w-4/5 px-4">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-52 rounded-lg object-cover', 'placeholderClass' => 'h-52 rounded-lg object-cover w-full'])
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
