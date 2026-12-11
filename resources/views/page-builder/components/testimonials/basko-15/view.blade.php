<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto text-center mb-16">
      <h2 class="font-heading text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 p-3">
        <div class="flex flex-col justify-between p-9 h-full bg-(--b-heading) transform hover:-translate-y-2 rounded-2xl transition duration-500 text-(--b-background)">
          <div class="mb-8">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-12', 'placeholderClass' => 'mb-12 size-10 rounded-full'])
            <p class="text-xl text-(--b-background) font-medium tracking-tight">{{ $item['quote'] }}</p>
          </div>
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-auto p-1.5">
              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
            </div>
            <div class="w-auto p-1.5">
              <h3 class="font-semibold text-(--b-background) tracking-tight">{{ $item['name'] }}</h3>
              <span class="text-sm text-(--b-background)/70 tracking-tight">{{ $item['role'] }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
