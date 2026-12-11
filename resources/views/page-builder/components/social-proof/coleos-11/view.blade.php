<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="border border-(--b-text)/20 rounded-xl">
      <div class="flex flex-wrap">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
