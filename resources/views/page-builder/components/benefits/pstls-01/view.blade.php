<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex justify-center">
      <div class="bg-(--b-background) pb-24 pt-16 ml-auto relative">
        @if ($elements['image'])
        <div class="xl:absolute left-0 -mt-40 xl:-ml-52">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto max-w-sm w-full', 'placeholderClass' => 'block mx-auto max-w-sm w-full aspect-[4/3]'])</div>
        @endif
        <div class="md:max-w-lg hidden xl:block px-64 py-80 bg-(--b-accent)/10 xl:absolute top-0 right-0 xl:-mr-52 -mr-48"></div>
        <div class="max-w-3xl xl:max-w-5xl mx-auto xl:ml-auto xl:-mr-20 mt-12 xl:mt-0 px-10 xl:px-32">
          <div class="flex xl:justify-end">
            <div class="w-full md:w-8/12 xl:w-10/12">
              <h2 class="max-w-xl text-4xl text-(--b-heading) font-heading">{{ $data['title'] }}</h2>
            </div>
          </div>
          <div class="flex flex-wrap -mx-4 mt-12 -mb-10 justify-end">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 xl:w-5/12 px-4 xl:px-10 mb-10">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              <h5 class="mt-8 mb-6 text-xl text-(--b-heading) font-heading">{{ $item['title'] }}</h5>
              <p class="leading-8 text-(--b-text)">{{ $item['text'] }}</p>
            </div>
            @endforeach
            <div class="w-full md:w-1/2 xl:w-5/12 px-4 xl:px-10 mb-10">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h5 class="mt-8 mb-6 text-xl text-(--b-heading) font-heading">{{ $data['subtitle'] }}</h5>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="leading-8 text-(--b-text)">{{ $data['extra_text'] }}</p>
              @endif
            </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
