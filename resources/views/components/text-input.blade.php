@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-900 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-orange-400 focus:ring-orange-400 rounded-md shadow-sm']) }}>
