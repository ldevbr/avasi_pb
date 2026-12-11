<div class="bg-no-repeat overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-12 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      @endif
      <h2 class="my-2 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap max-w-5xl mx-auto mb-6">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 px-3 mb-6">
        <div class="p-8 bg-(--b-background) shadow-sm rounded-sm">
          <div class="flex items-center mb-4">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-16 w-16 rounded-full object-cover', 'placeholderClass' => 'h-16 w-16 rounded-full object-cover size-10'])
            <div class="pl-4">
              <p class="text-xl">{{ $item['name'] }}</p>
              <p class="text-(--b-accent)">{{ $item['role'] }}</p>
            </div>
          </div>
          <p class="leading-loose text-(--b-text)">{{ $item['quote'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 text-xs font-semibold leading-none'])</div>
  </div>
</div>
