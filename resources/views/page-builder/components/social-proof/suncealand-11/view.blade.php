<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h4 class="text-center text-3xl font-heading font-semibold mb-12 text-(--b-heading)">{{ $data['title'] }}</h4>
    <div class="flex flex-wrap items-center justify-center -mx-4 -mb-12">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-12">
        <div>
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
