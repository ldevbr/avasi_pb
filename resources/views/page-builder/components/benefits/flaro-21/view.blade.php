<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-7 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-14 text-(--b-text) text-center mx-auto md:max-w-2xl">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex justify-center">
      <div class="inline-block">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-11 mx-auto transform hover:translate-y-3 transition ease-in-out duration-1000 w-full aspect-[4/3] max-h-[40rem]'])
        @endif
        <ul class="flex flex-wrap justify-center -m-8">
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link uppercase'])</li>
          @if ($elements['secondary_button'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link uppercase'])</li>
          @endif
          @if ($elements['link'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link uppercase'])</li>
          @endif
          @if ($elements['link_2'])
          <li class="w-auto p-8">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link uppercase'])</li>
          @endif
        </ul>
      </div>
    </div>
  </div>
</div>
