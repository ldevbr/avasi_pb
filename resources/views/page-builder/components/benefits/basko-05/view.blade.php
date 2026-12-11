<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h1 class="font-heading mb-24 text-6xl text-(--b-heading) text-center tracking-tighter">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap items-end -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-10 mx-auto transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'mb-10 mx-auto transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
          <h3 class="mb-4 text-3xl text-(--b-heading) font-semibold">{{ $item['title'] }}</h3>
          <p class="text-(--b-text) tracking-tight max-w-xs mx-auto">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
