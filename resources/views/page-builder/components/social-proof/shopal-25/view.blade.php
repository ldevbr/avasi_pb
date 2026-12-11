<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h4 class="text-lg font-black mb-6 text-center text-(--b-heading)">{{ $data['title'] }}</h4>
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4 -mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 xl:w-1/6 px-4 mb-8">
          <div class="flex items-center justify-center px-6 h-36 bg-(--b-heading) border-2 border-(--b-text)/20 shadow-sm rounded-md text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'img-fluid', 'placeholderClass' => 'img-fluid h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
