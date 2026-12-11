<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="text-6xl sm:text-9xl xl:text-9xl text-(--b-heading) font-semibold md:mb-20 font-heading">{{ $data['title'] }}</h1>
    <div class="flex justify-center relative">
      @foreach ($data['questions'] as $item)
      <div class="hidden xl:block shrink-0 py-24">
        <div class="flex flex-wrap gap-12">
          <div class="relative h-64 opacity-30">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'rounded-3xl w-52 h-full object-cover opacity-30', 'placeholderClass' => 'rounded-3xl w-52 h-full object-cover opacity-30'])
            <div class="absolute left-4 bottom-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="24" fill="currentColor"></circle></svg>
            </div>
          </div>
          <div>
            <h2 class="text-(--b-heading)/20 text-3xl sm:text-5xl lg:text-7xl font-semibold tracking-tight mb-10 max-w-xs sm:max-w-sm lg:max-w-xl font-heading">{{ $item['question'] }}</h2>
            <p class="text-(--b-text)/20 text-lg sm:text-xl font-medium max-w-md sm:max-w-xl tracking-tight">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="flex justify-center gap-4">
      <span class="inline-flex items-center justify-center rounded-lg h-16 bg-(--b-surface) hover:bg-(--b-background) transition duration-200 px-4 py-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 18 18" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
        </svg>
      </span>
      <span class="inline-flex items-center justify-center rounded-lg h-16 bg-(--b-surface) hover:bg-(--b-background) transition duration-200 px-4 py-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 18 18" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
