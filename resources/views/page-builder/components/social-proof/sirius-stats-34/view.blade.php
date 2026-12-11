<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full md:w-1/2 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20 relative">
                    <span class="absolute top-0 right-0 mt-4 mr-4">
                        <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="currentColor"></path>
                          <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="flex items-center mb-8">
                        @if ($elements['badge'] && filled($data['badge']))
                        <p class="text-(--b-accent) mr-2 font-semibold">{{ $data['badge'] }}</p>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['extra_text'] }}</span>
                        @endif
                    </div>
                    <h1 class="text-(--b-accent) mb-8 text-4xl font-semibold">{{ $data['title'] }}</h1>
                    <div class="relative mb-4 bg-(--b-accent)/10 rounded-2xl h-1">
                        <div class="absolute top-0 bottom-0 bg-(--b-accent) rounded-sm w-1/3">
                          <svg class="absolute top-1/2 right-0 transform -translate-y-1/2" width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="8" cy="8" r="8" fill="currentColor"></circle><g filter="url(#filter0_d)"><circle cx="8" cy="8" r="3" fill="white"></circle></g><defs><filter x="5" y="5" width="6" height="7" filterunits="userSpaceOnUse" color-interpolation-filters="sRGB"><feflood flood-opacity="0" result="BackgroundImageFix"></feflood><fecolormatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"></fecolormatrix><feoffset dy="1"></feoffset><fecolormatrix type="matrix" values="0 0 0 0 0.02 0 0 0 0 0.14 0 0 0 0 0.38 0 0 0 0.4 0"></fecolormatrix><feblend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"></feblend><feblend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"></feblend></filter></defs></svg>
                        </div>
                    </div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20 relative">
                    <span class="absolute top-0 right-0 mt-4 mr-4">
                        <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="currentColor"></path>
                          <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="flex items-center mb-8">
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="text-(--b-accent) mr-2 font-semibold">{{ $data['extra_text_2'] }}</p>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['extra_text_3'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <h1 class="text-(--b-accent) mb-8 font-semibold">{{ $data['extra_text_4'] }}</h1>
                    @endif
                    <div class="relative mb-4 bg-(--b-accent)/10 rounded-2xl h-1">
                        <div class="absolute top-0 bottom-0 bg-(--b-accent) rounded-sm w-1/3">
                            <svg class="absolute top-1/2 right-0 transform -translate-y-1/2" width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="8" cy="8" r="8" fill="currentColor"></circle><g filter="url(#filter0_d)"><circle cx="8" cy="8" r="3" fill="white"></circle></g><defs><filter x="5" y="5" width="6" height="7" filterunits="userSpaceOnUse" color-interpolation-filters="sRGB"><feflood flood-opacity="0" result="BackgroundImageFix"></feflood><fecolormatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0"></fecolormatrix><feoffset dy="1"></feoffset><fecolormatrix type="matrix" values="0 0 0 0 0.02 0 0 0 0 0.14 0 0 0 0 0.38 0 0 0 0.4 0"></fecolormatrix><feblend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"></feblend><feblend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"></feblend></filter></defs></svg>
                        </div>
                    </div>
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_5'] }}</p>
                    @endif
                </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20 relative">
                    <span class="absolute top-0 right-0 mt-4 mr-4">
                        <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="currentColor"></path>
                          <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="flex items-center mb-8">
                        <p class="text-(--b-accent) mr-2 font-semibold">{{ $item['title'] }}</p>
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $item['text'] }}</span>
                    </div>
                    <h1 class="text-(--b-accent) mb-8 text-4xl font-semibold">{{ $item['extra_text'] }}</h1>
                    <div class="chart"></div>
                </div>
            </div>
            @endforeach
            @endif
            </div>
    </div>
</div>
