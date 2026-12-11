<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <h2 class="mb-16 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="p-6 h-full bg-(--b-background)/60 border rounded-4xl">
          <div class="flex flex-col justify-between h-full">
            <div class="mb-5 block">
              <div class="flex flex-wrap mb-4 -m-2">
                <div class="w-auto p-2">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
                </div>
                <div class="w-auto p-2">
                  <h3 class="font-semibold leading-normal text-(--b-heading)">{{ $item['name'] }}</h3>
                  <p class="text-(--b-text) uppercase">{{ $item['role'] }}</p>
                </div>
              </div>
              <p class="text-lg font-medium">{{ $item['quote'] }}</p>
            </div>
            <div class="block">
              <p class="text-sm text-(--b-text) font-medium">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
