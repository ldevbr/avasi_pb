<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-col justify-between h-full">
          <div class="md:max-w-md block">
            <h2 class="mb-4 text-6xl md:text-7xl font-bold font-heading tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-12 text-(--b-text) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
          </div>
          <div class="block">
            <div class="mb-7 flex flex-wrap">
              @foreach ($data['questions'] as $item)
              <div class="w-full">
                <span class="block border-b border-(--b-text)/20">
                  <div class="flex flex-wrap justify-between py-7 -m-1.5">
                    <div class="flex-1 p-1.5">
                      <h3 class="text-lg font-bold font-heading leading-normal text-(--b-heading)">{{ $item['question'] }}</h3>
                      <div class="overflow-hidden h-0 duration-500">
                        <p class="mt-5 text-(--b-text) font-medium leading-relaxed">{{ $item['answer'] }}</p>
                      </div>
                    </div>
                    <div class="w-auto p-1.5">
                      <div>
                        <svg class="relative top-1.5" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="9" cy="9" r="9" fill="currentColor"></circle>
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.00078 4.79999C9.33215 4.79999 9.60078 5.06862 9.60078 5.39999V8.39999H12.6008C12.9322 8.39999 13.2008 8.66862 13.2008 8.99999C13.2008 9.33136 12.9322 9.59999 12.6008 9.59999H9.60078V12.6C9.60078 12.9314 9.33215 13.2 9.00078 13.2C8.66941 13.2 8.40078 12.9314 8.40078 12.6V9.59999H5.40078C5.06941 9.59999 4.80078 9.33136 4.80078 8.99999C4.80078 8.66862 5.06941 8.39999 5.40078 8.39999L8.40078 8.39999V5.39999C8.40078 5.06862 8.66941 4.79999 9.00078 4.79999Z" fill="white"></path>
                        </svg>
                      </div>
                      <div class="hidden">
                        <svg class="relative top-1.5" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="9" cy="9" r="9" fill="currentColor"></circle>
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M6 9.00002C6 8.66865 6.26863 8.40002 6.6 8.40002L11.4 8.40002C11.7314 8.40002 12 8.66865 12 9.00002C12 9.3314 11.7314 9.60002 11.4 9.60002L6.6 9.60002C6.26863 9.60002 6 9.3314 6 9.00002Z" fill="white"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </span>
              </div>
              @endforeach
              </div>
            <p class="font-medium text-(--b-text)">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span>{{ $data['extra_text'] }}</span>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent) font-semibold'])
            </p>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto transform hover:-translate-y-4 transition ease-in-out duration-1000 w-full', 'placeholderClass' => 'mx-auto transform hover:-translate-y-4 transition ease-in-out duration-1000 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
