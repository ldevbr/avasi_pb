<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h3 class="font-heading text-lg font-medium mb-6 text-(--b-heading)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex h-32 px-4 items-center justify-center border-r border-transparent sm:border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
