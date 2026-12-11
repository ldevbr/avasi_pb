<div class="overflow-hidden relative overflow-x-clip">
  <div class="container px-4 mx-auto mt-12 relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:pt-20 max-w-md">
          <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-8 mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])
        </div>
      </div>
      <div class="w-full lg:w-1/2 mt-20 lg:mt-0">
        <div class="flex justify-center lg:justify-end">
          <div class="mr-4 lg:mr-8">
            <div class="hidden xl:flex w-full justify-center">
            </div>@if ($elements['images'] && filled($data['images']))
@foreach ($data['images'] as $item)
@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-8 w-full', 'placeholderClass' => 'block mx-auto mb-8 w-full aspect-[4/3]'])
@endforeach
@endif<div class="hidden xl:block bg-(--b-background) w-64 h-12"></div>
          </div>
          <div>@if ($elements['images_2'] && filled($data['images_2']))
@foreach ($data['images_2'] as $item)
@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-8 w-full', 'placeholderClass' => 'block mx-auto mb-8 w-full aspect-[4/3]'])
@endforeach
@endif<div class="hidden xl:block bg-(--b-background) w-64 h-12"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
