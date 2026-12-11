<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="mb-8 text-sm font-bold font-heading text-(--b-text)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -mx-4 -mb-6">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-6">
        <div class="py-10 px-2 rounded-md border border-(--b-accent)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-6', 'placeholderClass' => 'mx-auto h-6 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
