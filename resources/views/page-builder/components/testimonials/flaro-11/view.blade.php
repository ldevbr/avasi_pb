<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-4 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-20 text-lg text-(--b-heading) font-medium">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap sm:items-center -m-4">
          <div class="w-full sm:w-auto p-4">
            <span class="inline-block mx-auto overflow-hidden rounded-xl">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'transform hover:scale-105 transition ease-in-out duration-1000', 'placeholderClass' => 'transform hover:scale-105 transition ease-in-out duration-1000 size-10 rounded-full'])
            </span>
          </div>
          <div class="w-full sm:flex-1 p-4">
            <div class="sm:w-64">
              <h3 class="mb-4 text-lg font-bold font-heading leading-snug text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="mb-4 font-medium leading-relaxed">{{ $item['quote'] }}</p>
              <h3 class="font-bold font-heading text-(--b-heading)">{{ $item['role'] }}</h3>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
