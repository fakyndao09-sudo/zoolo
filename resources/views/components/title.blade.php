@props(['titre'])


<div class="relative pt-6 mb-4">
    <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">{{ $titre }}</h3>
    <!-- Pattes en diagonale -->
    <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-24 h-12 pointer-events-none">
        <i class="fas fa-paw absolute left-0 bottom-0 text-rose-500 text-xl"></i>
        <i class="fas fa-paw absolute left-6 bottom-2 text-rose-400/80 text-lg -rotate-12"></i>
        <i class="fas fa-paw absolute left-12 top-0 text-rose-300/70 text-base rotate-6"></i>
    </div>
</div>

