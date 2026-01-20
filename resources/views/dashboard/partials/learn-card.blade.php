<div x-show="matches('{{ addslashes($item->title) }}', '{{ $item->category }}')"
    @click="openDetail(
            {{ $item->id }}, 
            '{{ addslashes($item->title) }}', 
            `{{ addslashes($item->content) }}`, 
            '{{ $item->image_url }}', 
            '{{ $item->category }}', 
            '{{ addslashes($item->battle_insight) }}'
        )"
    class="group cursor-pointer bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex flex-col h-full">

    <div class="h-32 bg-slate-100 relative overflow-hidden shrink-0">
        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
        <span class="absolute top-2 right-2 bg-white/90 dark:bg-slate-900/90 px-2 py-1 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-200 shadow-sm uppercase">
            {{ $item->category }}
        </span>

        <div x-show="readMaterials.includes({{ $item->id }})"
            class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs shadow-md border-2 border-white dark:border-slate-800" title="Sudah Dibaca">
            ✓
        </div>
    </div>

    <div class="p-4 flex flex-col flex-1">
        <h4 class="font-bold text-lg text-slate-800 dark:text-slate-100 {{ $color ?? 'text-indigo-600' }} transition-colors">
            {{ $item->title }}
        </h4>
        <p class="text-xs text-slate-500 mt-2 line-clamp-2 flex-1">
            {{ $item->summary }}
        </p>
    </div>
</div>