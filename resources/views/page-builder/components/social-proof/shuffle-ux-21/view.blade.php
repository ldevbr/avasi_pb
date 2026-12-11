<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="max-w-md">
          <h2 class="mb-6 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -m-4">
          @foreach ($data['logos'] as $item)
          <div class="w-1/2 md:w-1/3 p-4">
            <div class="bg-(--b-surface) rounded-lg py-12">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
