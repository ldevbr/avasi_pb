<div class="relative overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 right-0 object-cover w-full', 'placeholderClass' => 'absolute top-0 right-0 object-cover w-full aspect-[4/3]'])
  @endif
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['image_2'])
      <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
        <div class="relative">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block w-full relative', 'placeholderClass' => 'block w-full relative aspect-[4/3]'])
        </div>
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md mx-auto">
          <h2 class="text-4xl lg:text-5xl font-heading mb-9 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-8 text-(--b-heading) mb-14">{{ $data['subtitle'] }}</p>
          @endif
          <div>
            @foreach ($data['benefits'] as $item)
            <div class="flex items-center mb-8">
              <p class="text-(--b-heading)">{{ $item['title'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
