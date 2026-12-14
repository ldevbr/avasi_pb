<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-(--b-heading) text-center mb-20">{{ $data['title'] }}</h1>
        <div class="max-w-3xl mx-auto">
            @foreach ($data['questions'] as $item)
            <div class="w-full py-6 border-t border-b border-(--b-text)/10">
                <div class="flex items-center gap-2">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clippath>
                                <rect width="20" height="20" fill="white"></rect>
                              </clippath>
                            </defs>
                        </svg>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clippath>
                                <rect width="20" height="20" fill="white"></rect>
                              </clippath>
                            </defs>
                        </svg>
                    </div>
                    <p class="pb-heading text-(--b-heading) text-left">{{ $item['question'] }}</p>
                </div>
                <div class="duration-500">
                    <p class="text-(--b-heading) text-left mt-5">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
