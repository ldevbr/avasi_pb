<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-50 container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="h-full md:max-w-lg">
          <div class="flex flex-wrap h-full -m-6">
            <div class="w-full p-6">
              <h2 class="mb-6 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="px-4 mt-12 md:mt-0 md:w-1/2 md:absolute md:right-0 md:top-1/2 md:transform md:-translate-y-1/2">
    <div class="flex flex-nowrap -m-4">
      @foreach ($data['testimonials'] as $item)
      <div class="shrink-0 p-4">
        <div class="max-w-xl bg-(--b-heading) py-16 px-20 rounded-10 text-(--b-background)">
          <p class="my-16 font-heading font-medium text-2xl text-(--b-background)">{{ $item['quote'] }}</p>
          <p class="font-heading font-bold text-lg text-(--b-background)">{{ $item['name'] }}</p>
          <p class="text-sm text-(--b-background)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
