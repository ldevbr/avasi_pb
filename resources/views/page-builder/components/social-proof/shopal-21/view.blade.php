<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h4 class="text-lg font-black text-(--b-accent) mb-16 text-center">{{ $data['title'] }}</h4>
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4 -mb-18">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-18">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'img-fluid block mx-auto', 'placeholderClass' => 'img-fluid block mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
