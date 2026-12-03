<header
    class="relative isolate z-10 flex h-16 flex-col items-center overflow-hidden transition-[margin-top] duration-500 md:h-32 md:data-[collapsed=true]:mt-[calc((--spacing(5))+2*(--spacing(2))-(--spacing(32)))] lg:h-40 lg:data-[collapsed=true]:mt-[calc((--spacing(5))+2*(--spacing(2))-(--spacing(40)))]"
    :class="{ 'fixed top-0 inset-x-0': navigationOpen }"
    data-collapsed="{{ json_encode($collapsed) }}"
>
    <div class="bg-header absolute top-0 left-0 z-0 h-full w-[500vw]"></div>
    <div class="max-w-content z-10 flex w-full justify-between overflow-hidden">
        <div class="flex min-w-0">
            <a
                class="hover:bg-overlay mr-2 flex h-full cursor-pointer items-center px-3 md:hidden print:hidden"
                @click="navigationOpen = !navigationOpen"
            >
                <s:partial src="icons/menu" class="h-8 fill-current" />
            </a>

            <a
                href="{{ sroute("home") }}"
                aria-hidden="true"
                title="Home"
                class="flex"
                tabindex="-1"
                data-turbo-frame="mainframe"
            >
                <img
                    src="/img/myface.png"
                    alt=""
                    class="mr-2 h-[160%] translate-y-[-15%] transform md:mr-4 lg:mr-8 print:h-full print:translate-y-0"
                />
                <div class="my-auto grow" style="height: 80%">
                    <s:partial
                        src="icons/site-title"
                        class="h-full fill-current text-black"
                    />
                </div>
            </a>
        </div>

        <div
            class="hidden shrink-0 items-end pr-2 pb-2.5 transition-[visibility] duration-500 md:flex md:in-data-[collapsed=true]:invisible print:hidden"
        >
            <a
                href="{{ sroute("work-with-me") }}"
                data-turbo-frame="mainframe"
                class="group text-sm font-normal text-black/65 no-underline transition-colors visited:text-black/65 hover:text-black focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-black"
            >
                <span
                    class="border-b border-transparent transition-colors group-hover:border-black/60"
                >
                    Want to work with me?
                </span>
            </a>
        </div>
    </div>
    <nav
        aria-label="Site navigation"
        class="md:bg-overlay fixed top-16 bottom-0 z-10 w-full -translate-x-full transition-transform duration-300 md:relative md:top-0 md:translate-x-0"
        :class="{
            'translate-x-0': navigationOpen,
            '-translate-x-full md:translate-x-0': !navigationOpen,
        }"
    >
        <div
            class="md:max-w-content relative isolate h-full overflow-x-hidden overflow-y-auto md:mx-auto md:flex md:h-full md:justify-between"
        >
            <div
                class="bg-header absolute inset-0 z-0 w-[500vw] md:opacity-0"
            ></div>
            <div class="relative z-10 md:flex">
                <s:nav handle="main">
                    <a
                        href="{{ $url }}"
                        data-turbo-frame="mainframe"
                        class="group hover:bg-overlay relative flex items-center px-4 py-3 font-bold text-black uppercase hover:opacity-100 focus:opacity-100 aria-[current]:opacity-100 md:px-2 md:py-2 md:opacity-50"
                        @click="navigationOpen = false"
                        @if ($is_current)
                            aria-current="page"
                        @endif
                    >
                        <s:partial :src="'icons/'.$icon" class="mr-2 size-5" />
                        <span
                            class="border-b-2 border-transparent group-hover:border-black [[aria-current]>&]:border-black"
                        >
                            {{ $title }}
                        </span>
                    </a>
                </s:nav>
            </div>
            <div class="relative z-10 md:flex">
                @foreach (sglobal("contact.socials") as $account)
                    <a
                        href="{{ $account["link"] }}"
                        aria-label="{{ $account["name"] }}"
                        title="{{ $account["name"] }}"
                        target="_blank"
                        class="hover:bg-overlay flex min-w-10 items-center justify-start px-4 py-3 hover:opacity-100 focus:opacity-100 md:justify-center md:px-2 md:py-0 md:opacity-50"
                        {{ $account["represent"] ? 'rel="me"' : "" }}
                    >
                        <s:partial
                            :src="'icons/' . $account['icon']"
                            :class="($account['classes'] ?? '') . ' h-6'"
                        />
                        <span class="ml-2 md:sr-only">
                            {{ $account["name"] }}
                        </span>
                    </a>
                @endforeach
            </div>
            <div class="relative z-10 md:hidden">
                <a
                    href="{{ sroute("work-with-me") }}"
                    data-turbo-frame="mainframe"
                    class="hover:bg-overlay relative flex items-center px-4 py-3 text-sm font-normal text-black/75 no-underline visited:text-black/75 hover:text-black"
                    @click="navigationOpen = false"
                >
                    <span>Want to work with me?</span>
                </a>
            </div>
        </div>
    </nav>
</header>
