<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <h2 class="text-center text-xl font-extrabold mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
