<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="font-heading mb-10 text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
  </div>
  <div class="flex flex-nowrap justify-center items-center -m-4">
    @foreach ($data['logos'] as $item)
    <div class="shrink-0 w-64 p-4">
      <div class="py-24 px-8 h-full bg-(--b-background) rounded-3xl">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
      </div>
    </div>
    @endforeach
    </div>
  <div class="flex flex-nowrap justify-center items-center -m-4">
    @foreach ($data['logos_2'] as $item)
    <div class="shrink-0 w-64 p-4">
      <div class="py-24 px-8 h-full bg-(--b-background) rounded-3xl">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      </div>
    </div>
    @endforeach
    </div>
</div>
