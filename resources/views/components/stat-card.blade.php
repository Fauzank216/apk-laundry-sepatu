<div class="flex items-center gap-4 border border-gray-300 rounded-sm p-2 lg:p-4 bg-white">
    <div class="p-2 bg-blue-50 text-blue-500 rounded-lg">
        {{$slot}}
    </div>
    <div>
        <p class="text-xs text-gray-300 md:text-lg">{{$title}}</p>
        <p class="font-semibold text-base md:text-xl text-slate-700">{{$content}}</p>
    </div>
</div>