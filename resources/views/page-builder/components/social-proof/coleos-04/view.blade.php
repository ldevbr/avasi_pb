<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center">
      <div class="w-full lg:w-1/2 p-4">
        <h1 class="text-(--b-heading) font-heading text-3xl lg:text-5xl font-semibold">{{ $data['title'] }}</h1>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="border border-(--b-text)/20 rounded-xl">
          <div class="flex flex-wrap">
            @foreach ($data['logos'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/3">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
