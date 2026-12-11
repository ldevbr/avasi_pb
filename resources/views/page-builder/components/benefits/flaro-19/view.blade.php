<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-20 text-6xl md:text-8xl xl:text-9xl font-bold font-heading text-center tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-16 md:-m-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-16 md:p-3">
        <div class="px-10 pt-11 text-center bg-(--b-surface) h-96 rounded-4xl">
          <h3 class="mb-3 text-xl font-bold font-heading leading-normal text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto h-72 object-cover rounded-3xl shadow-2xl transform hover:translate-y-3 transition ease-in-out duration-1000', 'placeholderClass' => 'mx-auto h-72 object-cover rounded-3xl shadow-2xl transform hover:translate-y-3 transition ease-in-out duration-1000 w-full'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
