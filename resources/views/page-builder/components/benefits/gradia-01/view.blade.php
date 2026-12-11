<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-lg">
          <h2 class="mb-6 font-heading font-bold text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-20 text-base text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <ul>
            @foreach ($data['benefits'] as $item)
            <li class="mb-4 flex items-center font-heading font-semibold text-lg text-(--b-heading)">
              <p>{{ $item['title'] }}</p>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">
        <div class="bg-gradient-orange mx-auto max-w-lg h-96 rounded-3xl">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative top-10 mx-auto transform hover:-translate-y-16 transition ease-in-out duration-500 w-full', 'placeholderClass' => 'relative top-10 mx-auto transform hover:-translate-y-16 transition ease-in-out duration-500 w-full aspect-[4/3]'])</div>
      </div>
      @endif
    </div>
  </div>
</div>
