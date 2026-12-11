<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <h2 class="text-center text-xl font-extrabold mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 xl:w-1/3">
        <div class="flex items-center justify-center h-32 p-6 border-b-3 xl:border-r-3 border-(--b-accent)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto h-8', 'placeholderClass' => 'block mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
