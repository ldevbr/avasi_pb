<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text'] }}</h1>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_2'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_3'] }}</h1>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_4'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_5'] }}</h1>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_6'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_7'] }}</h1>
                    @endif
                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_8'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_9'] }}</h1>
                    @endif
                    @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_10'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_11'] }}</h1>
                    @endif
                    @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_12'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center mb-6">
                        <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_13'] }}</h1>
                    @endif
                    @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
                    <p class="text-(--b-text) text-xs font-medium">{{ $data['extra_text_14'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
