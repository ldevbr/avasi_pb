<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h3 class="mb-8 text-center text-lg text-(--b-accent)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap items-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 p-4">
        <div class="py-16 bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
