<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4 mb-12">
      <div class="w-full md:w-2/3 px-4 mb-4 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <h2 class="pb-eyebrow mb-6 max-w-md text-(--b-heading)">{{ $data['badge'] }}</h2>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/3 px-4">
        <div class="flex flex-wrap items-center">
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn w-full md:w-auto mb-4 md:mb-0 md:mr-8 transform'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary w-full md:w-auto transform'])
            @endif
        </div>
      </div>
    </div>
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<ul>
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
