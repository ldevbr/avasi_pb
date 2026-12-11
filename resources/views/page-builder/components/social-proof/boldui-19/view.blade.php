<div class="overflow-x-clip">
  <div class="flex flex-wrap">
    @foreach ($data['logos'] as $item)
    <div class="w-1/2 md:w-1/3 lg:w-1/6 h-40 md:h-60 border-b lg:border-b-0 border-r">
      <div class="flex h-full items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-7', 'placeholderClass' => 'h-7 h-8 w-28'])
      </div>
    </div>
    @endforeach
    </div>
</div>
