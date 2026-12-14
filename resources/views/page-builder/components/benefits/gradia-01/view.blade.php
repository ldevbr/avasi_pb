<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-lg">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-20 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <ul>
            @foreach ($data['benefits'] as $item)
            <li class="mb-4 flex items-center font-heading font-semibold text-lg text-(--b-heading)">
              <p class="pb-heading">{{ $item['title'] }}</p>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">
        <div class="mx-auto max-w-lg h-96 rounded-3xl">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative top-10 mx-auto transform hover:-translate-y-16 transition ease-in-out duration-500 w-full aspect-[4/3] max-h-[40rem]'])</div>
      </div>
      @endif
    </div>
  </div>
</div>
