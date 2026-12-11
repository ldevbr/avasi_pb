<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-4 border border-(--b-text)/20 rounded-3xl">
      <div class="flex flex-wrap items-center py-11 -m-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/3 lg:w-1/6 p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
