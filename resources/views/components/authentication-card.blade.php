<div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-br from-teal-600 via-emerald-500 to-cyan-600 p-6">
    <div class="mb-6">
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md px-8 py-6 bg-white/80 shadow-xl backdrop-blur-sm rounded-lg">
        {{ $slot }}
    </div>
</div>