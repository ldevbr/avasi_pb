<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-12 text-center text-xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 p-4">
        <div class="flex w-full h-32 items-center justify-center border-2 border-(--b-text)/20 rounded-lg">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-16', 'placeholderClass' => 'h-16 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
