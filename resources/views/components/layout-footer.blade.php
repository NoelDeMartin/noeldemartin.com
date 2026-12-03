<footer class="bg-grey-light p-4 print:hidden">
    <div
        class="max-w-content mx-auto flex flex-col items-center text-sm md:flex-row"
    >
        <div class="flex items-center">
            Built with
            <span class="mr-2 flex items-center" title="Time, Brains & Passion">
                <s:partial src="icons/time" class="ml-1 size-4" />
                <s:partial src="icons/brains" class="ml-1 size-4" />
                <s:partial src="icons/passion" class="ml-1 size-4" />
            </span>
            by Noel De Martin
        </div>
        <div class="grow"></div>
        <div class="mt-4 flex items-center gap-4 md:mt-0">
            <a
                href="{{ sroute('work-with-me') }}"
                class="hover:text-blue-darkest underline"
                data-turbo-frame="mainframe"
            >
                work with me
            </a>
            <a
                href="{{ sroute('site') }}"
                class="hover:text-blue-darkest underline"
                data-turbo-frame="mainframe"
            >
                about this site
            </a>
        </div>
    </div>
</footer>
