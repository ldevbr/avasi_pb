<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="mb-7 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-11 text-(--b-text) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
          @endif
          <div class="md:inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border shadow-2xl ease-in-out'])
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-2xl ml-auto">
          <div class="flex flex-wrap">
            @foreach ($data['questions'] as $item)
            <div class="w-full">
              <span class="block border-b border-(--b-text)/20">
                <div class="flex flex-wrap justify-between py-7 -m-1.5">
                  <div class="flex-1 p-1.5">
                    <div class="flex flex-wrap -m-1.5">
                      <div class="w-auto p-1.5">
                        <svg class="relative top-1" width="15" height="15" viewbox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M5.14229 5.625C5.48549 4.89675 6.41152 4.375 7.50003 4.375C8.88075 4.375 10 5.21447 10 6.25C10 7.12465 9.20152 7.85942 8.12142 8.06662C7.78242 8.13166 7.50003 8.40482 7.50003 8.75M7.5 10.625H7.50625M13.125 7.5C13.125 10.6066 10.6066 13.125 7.5 13.125C4.3934 13.125 1.875 10.6066 1.875 7.5C1.875 4.3934 4.3934 1.875 7.5 1.875C10.6066 1.875 13.125 4.3934 13.125 7.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                      </div>
                      <div class="flex-1 p-1.5">
                        <h3 class="font-semibold leading-normal text-(--b-heading)">{{ $item['question'] }}</h3>
                        <div class="overflow-hidden h-0 duration-500">
                          <p class="mt-4 mb-5 text-(--b-text) font-medium leading-relaxed">{{ $item['answer'] }}</p>
                          <p class="text-(--b-text) font-medium leading-relaxed">{{ $item['extra_text'] }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-auto p-1.5">
                    <div class="hidden">
                      <svg class="relative top-1" width="15" height="15" viewbox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.21967 3.21967C3.51256 2.92678 3.98744 2.92678 4.28033 3.21967L7.5 6.43934L10.7197 3.21967C11.0126 2.92678 11.4874 2.92678 11.7803 3.21967C12.0732 3.51256 12.0732 3.98744 11.7803 4.28033L8.56066 7.5L11.7803 10.7197C12.0732 11.0126 12.0732 11.4874 11.7803 11.7803C11.4874 12.0732 11.0126 12.0732 10.7197 11.7803L7.5 8.56066L4.28033 11.7803C3.98744 12.0732 3.51256 12.0732 3.21967 11.7803C2.92678 11.4874 2.92678 11.0126 3.21967 10.7197L6.43934 7.5L3.21967 4.28033C2.92678 3.98744 2.92678 3.51256 3.21967 3.21967Z" fill="black"></path>
                      </svg>
                    </div>
                    <div>
                      <svg class="relative top-1" width="15" height="15" viewbox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 2.25C7.91421 2.25 8.25 2.58579 8.25 3V6.75H12C12.4142 6.75 12.75 7.08579 12.75 7.5C12.75 7.91421 12.4142 8.25 12 8.25H8.25V12C8.25 12.4142 7.91421 12.75 7.5 12.75C7.08579 12.75 6.75 12.4142 6.75 12V8.25H3C2.58579 8.25 2.25 7.91421 2.25 7.5C2.25 7.08579 2.58579 6.75 3 6.75L6.75 6.75V3C6.75 2.58579 7.08579 2.25 7.5 2.25Z" fill="black"></path>
                      </svg>
                    </div>
                  </div>
                </div>
              </span>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
