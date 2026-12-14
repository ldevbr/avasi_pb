<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="grid md:grid-cols-2 lg:grid-cols-4 justify-center gap-16 xl:gap-40">
      @foreach ($data['benefits'] as $item)
      <div class="max-w-sm mx-auto text-center">
        <h3 class="pb-heading mb-10 text-(--b-heading)">{{ $item['title'] }}</h3>
        <p class="text-(--b-text)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
  </div>
</div>
