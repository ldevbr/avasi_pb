<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <div class="max-w-md mb-16">
      <h2 class="text-(--b-heading) uppercase">{{ $data['extra_text'] }}</h2>
    </div>
    @endif
    <div class="relative z-10 flex flex-wrap -mx-4 mb-12">
      @if ($elements['link'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_2'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_3'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_4'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_5'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_6'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'pb-link relative h-32 flex items-center justify-center'])
      </div>
      @endif
    </div>
    <div class="relative">
      <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<ul class="relative">
        @foreach ($data['questions'] as $item)
        <li>
          <div class="block p-10 border">
            <div class="flex justify-between">
              <h1 class="pb-heading text-left text-(--b-heading)">{{ $item['question'] }}</h1>
              <span class="inline-block transform text-(--b-accent)">
                  <svg width="9" height="17" viewbox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
            </div>
            <div class="duration-500">
                <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $item['answer'] }}</p>
            </div>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
  </div>
</div>
