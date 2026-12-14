<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-20 text-(--b-heading)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-8">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap sm:items-center -m-4">
          <div class="w-full sm:w-auto p-4">
            <span class="inline-block mx-auto overflow-hidden rounded-xl">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'transform hover:scale-105 transition ease-in-out duration-1000 size-12'])
            </span>
          </div>
          <div class="w-full sm:flex-1 p-4">
            <div class="sm:w-64">
              <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="pb-quote mb-4">{{ $item['quote'] }}</p>
              <h3 class="text-(--b-heading)">{{ $item['role'] }}</h3>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
