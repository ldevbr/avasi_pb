<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center max-w-6xl mx-auto -m-9">
      <div class="w-full md:flex-1 p-9">
        <h2 class="mb-8 font-heading font-semibold text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-auto p-9">
        <div class="bg-gradient-cyan2 p-1 mx-auto overflow-hidden rounded-150">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover rounded-150 w-full', 'placeholderClass' => 'object-cover rounded-150 w-full aspect-[4/3]'])</div>
      </div>
      @endif
    </div>
  </div>
</div>
