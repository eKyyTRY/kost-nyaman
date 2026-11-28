<div class="space-y-4 text-sm">
    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Waktu</dt>
            <dd class="mt-0.5 font-semibold">{{ $log->created_at?->format('d M Y H:i:s') ?? '—' }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Aktor</dt>
            <dd class="mt-0.5 font-semibold">{{ $log->actor_name ?? 'Sistem' }} ({{ $log->actor_role ?? '—' }})</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Aksi / Modul</dt>
            <dd class="mt-0.5 font-semibold">{{ $log->action }} / {{ $log->module }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Subjek</dt>
            <dd class="mt-0.5 font-semibold break-all">{{ $log->subject_type ?? '—' }} #{{ $log->subject_id ?? '—' }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Keterangan</dt>
            <dd class="mt-0.5">{{ $log->description }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Hash</dt>
            <dd class="mt-0.5 break-all font-mono text-xs">{{ $log->hash_self }}</dd>
            <dd class="mt-1 break-all font-mono text-[11px] text-gray-500">prev: {{ $log->hash_prev ?? 'GENESIS' }}</dd>
        </div>
    </dl>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <div>
            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Sebelum</p>
            <pre class="max-h-48 overflow-auto rounded-lg bg-gray-50 p-3 text-[11px] leading-relaxed">{{ json_encode($log->before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '—' }}</pre>
        </div>
        <div>
            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Sesudah</p>
            <pre class="max-h-48 overflow-auto rounded-lg bg-gray-50 p-3 text-[11px] leading-relaxed">{{ json_encode($log->after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '—' }}</pre>
        </div>
    </div>
</div>
