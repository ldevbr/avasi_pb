<div class="relative overflow-hidden">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 right-0 -mt-52 lg:-mt-0 -mr-64">
      <div class="transform rotate-45 clip-path md:-mt-20">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mt-40 lg:mt-0 transform -rotate-45 h-full', 'placeholderClass' => 'mt-40 lg:mt-0 transform -rotate-45 h-full w-full'])
      </div>
    </div>
  </div>
  @endif
  <div class="relative container mx-auto px-4">
    <div class="flex py-24 lg:pb-52">
      <div class="w-full md:w-1/2 lg:mt-16">
        <div class="max-w-sm">
          <h2 class="mb-10 text-2xl sm:text-3xl md:text-5xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center py-4 px-6 transform'])
        </div>
      </div>
    </div>
  </div>
  @if ($elements['logos'] && filled($data['logos']))
  <div class="relative border-t pb-8 lg:pb-6">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap py-10 -mb-6 lg:-mb-4 -mx-4">
        @foreach ($data['logos'] as $item)
        <div class="w-1/2 lg:w-1/5 py-6 lg:py-4 px-4">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-8', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
  @endif
</div>
