<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mb-12">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm font-semibold uppercase text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-3xl sm:text-4xl text-(--b-heading) mt-2 mb-6">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
        <div class="p-6 bg-(--b-surface) rounded-md">
          <div class="flex items-center justify-center w-14 h-14 mb-6 bg-(--b-background) rounded-xs">
            <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M16.3345 2.75024H7.66549C4.64449 2.75024 2.75049 4.88924 2.75049 7.91624V16.0842C2.75049 19.1112 4.63549 21.2502 7.66549 21.2502H16.3335C19.3645 21.2502 21.2505 19.1112 21.2505 16.0842V7.91624C21.2505 4.88924 19.3645 2.75024 16.3345 2.75024Z" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M10.6925 12.0002C10.6925 13.0222 9.8635 13.8522 8.8405 13.8522C7.8185 13.8522 6.9895 13.0222 6.9895 12.0002C6.9895 10.9782 7.8185 10.1482 8.8405 10.1482C9.8635 10.1482 10.6925 10.9782 10.6925 12.0002Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M10.6924 12.0002H17.0104V13.8522" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M14.1816 13.8518V11.9998" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <h3 class="max-w-xxs font-heading font-medium text-lg text-(--b-heading) mb-4">{{ $item['question'] }}</h3>
          <ul>
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-2">
              <svg width="12" height="10" viewbox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.33325 5L10.6666 5M10.6666 5L6.66658 1M10.6666 5L6.66658 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <span class="text-(--b-heading) leading-7 ml-2">{{ $line }}</span>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
