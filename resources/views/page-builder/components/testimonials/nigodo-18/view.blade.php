<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-2 -mb-8">
      <div class="w-full md:w-1/2 px-4 mb-8">
        <div class="h-full py-12 px-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
          <div class="h-full flex flex-col text-center">
            <h3 class="text-xl md:text-2xl font-extrabold leading-8 mb-auto text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block max-w-max h-18 mt-12 mb-2 mx-auto', 'placeholderClass' => 'block max-w-max h-18 mt-12 mb-2 mx-auto w-full'])
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="md:text-xl font-extrabold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-(--b-accent) font-bold">{{ $data['extra_text'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4 mb-8">
        <div class="h-full py-12 px-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md">
          <div class="h-full flex flex-col text-center">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h3 class="text-xl md:text-2xl font-extrabold leading-8 mb-auto text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
            @endif
            @if ($elements['image_2'])
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block max-w-max h-18 mt-12 mb-2 mx-auto', 'placeholderClass' => 'block max-w-max h-18 mt-12 mb-2 mx-auto w-full'])
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h4 class="md:text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="text-(--b-accent) font-bold">{{ $data['extra_text_4'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
