@extends('admin.layout')

@section('title', 'Tools')
@section('page-title', 'Integration tools')

@section('content')
    @php
        $colorMap = [
            'rose' => 'border-rose-500/25 bg-rose-500/10 text-rose-300',
            'violet' => 'border-violet-500/25 bg-violet-500/10 text-violet-300',
            'emerald' => 'border-emerald-500/25 bg-emerald-500/10 text-emerald-300',
            'teal' => 'border-teal-500/25 bg-teal-500/10 text-teal-300',
            'red' => 'border-red-500/25 bg-red-500/10 text-red-300',
            'indigo' => 'border-indigo-500/25 bg-indigo-500/10 text-indigo-300',
        ];
    @endphp

    <div class="mx-auto max-w-6xl">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-300" role="alert">
                <p class="font-medium">Please fix the following:</p>
                <ul class="mt-2 list-inside list-disc text-xs text-rose-200/90">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">
                    Catalog of automation connectors stored in the database.
                </p>
            </div>
            <button type="button" onclick="openModal('modal-add')"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_4px_24px_rgba(139,92,246,0.35)] transition duration-200 hover:brightness-110 hover:shadow-[0_6px_28px_rgba(139,92,246,0.45)] active:scale-[0.98]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Add tool
            </button>
        </div>

        <div class="mt-8 overflow-hidden rounded-2xl border border-white/8 bg-[#0d1018]">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/8 text-[10px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Tool</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($tools as $tool)
                            @php $c = $colorMap[$tool['color']] ?? $colorMap['violet']; @endphp
                            <tr class="text-slate-300 transition-colors duration-150 hover:bg-white/[0.04]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $iconUrl = $tool['icon'] ?? null;
                                            $iconForImg = is_string($iconUrl) && (
                                                preg_match('#^https?://#i', $iconUrl)
                                                || str_starts_with($iconUrl, '//')
                                            );
                                        @endphp
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border {{ $c }} text-lg" aria-hidden="true">
                                            @if ($iconForImg)
                                                <img src="{{ $iconUrl }}" alt="" class="h-full w-full object-cover" loading="lazy" decoding="async" referrerpolicy="no-referrer" />
                                            @else
                                                <span class="flex h-full w-full items-center justify-center text-xs font-semibold uppercase text-slate-400">{{ mb_substr((string) ($tool['name'] ?? '?'), 0, 1, 'UTF-8') }}</span>
                                            @endif
                                        </span>
                                        <div>
                                            <p class="font-medium text-[#e8edf4]">{{ $tool['name'] }}</p>
                                            <p class="mt-0.5 max-w-xs truncate text-xs text-slate-500">{{ $tool['description'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-400">{{ $tool['category'] }}</td>
                                <td class="px-5 py-4">
                                    @if ($tool['status'] === 'active')
                                        <span class="inline-flex rounded-full border border-emerald-500/25 bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400">Active</span>
                                    @else
                                        <span class="inline-flex rounded-full border border-slate-500/25 bg-slate-500/10 px-2.5 py-0.5 text-xs font-medium text-slate-400">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <button type="button"
                                        class="mr-2 rounded-lg px-2.5 py-1.5 text-xs font-medium text-violet-300 transition duration-150 hover:bg-violet-500/20 hover:text-violet-200 active:scale-[0.97]"
                                        data-tool='@json($tool)'
                                        onclick="openEditFromButton(this)">Edit</button>
                                    <button type="button"
                                        class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-rose-400 transition duration-150 hover:bg-rose-500/15 hover:text-rose-300 active:scale-[0.97]"
                                        data-id="{{ $tool['id'] }}"
                                        data-name="{{ e($tool['name']) }}"
                                        onclick="openDeleteFromButton(this)">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add modal --}}
    <div id="modal-add" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-add-title">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeModal('modal-add')"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-white/10 bg-[#0d1018] p-6 shadow-[0_24px_64px_rgba(0,0,0,0.6)]">
            <h2 id="modal-add-title" class="text-lg font-bold text-[#e8edf4]">Add integration tool</h2>
            <p class="mt-1 text-xs text-slate-500">Adds a new row to the catalog.</p>
            <form method="POST" action="{{ route('admin.tools.store') }}" class="mt-5 space-y-4" data-loading-form data-loading-label="Saving…">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="add-name">Name</label>
                    <input id="add-name" name="name" required maxlength="100"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="add-category">Category</label>
                    <input id="add-category" name="category" required maxlength="60" list="categories-list"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                    <datalist id="categories-list">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="add-icon">Icon URL</label>
                    <input id="add-icon" name="icon" type="text" inputmode="url" autocomplete="off" placeholder="https://example.com/icon.png"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="add-description">Description</label>
                    <textarea id="add-description" name="description" rows="3" maxlength="500"
                        class="w-full resize-none rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="add-status">Status</label>
                    <select id="add-status" name="status"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add')"
                        class="rounded-xl border border-white/10 px-4 py-2 text-sm font-medium text-slate-400 transition duration-150 hover:border-white/20 hover:bg-white/5 hover:text-slate-200">Cancel</button>
                    <button type="submit"
                        class="inline-flex min-h-[2.5rem] min-w-[5.5rem] items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-[0_4px_20px_rgba(139,92,246,0.35)] transition duration-150 hover:brightness-110 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit modal --}}
    <div id="modal-edit" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-edit-title">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeModal('modal-edit')"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-white/10 bg-[#0d1018] p-6 shadow-[0_24px_64px_rgba(0,0,0,0.6)]">
            <h2 id="modal-edit-title" class="text-lg font-bold text-[#e8edf4]">Edit tool</h2>
            <p class="mt-1 text-xs text-slate-500">Update metadata for this catalog entry.</p>
            <form id="form-edit" method="POST" class="mt-5 space-y-4" data-loading-form data-loading-label="Updating…">
                @csrf
                @method('PUT')
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="edit-name">Name</label>
                    <input id="edit-name" name="name" required maxlength="100"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="edit-category">Category</label>
                    <input id="edit-category" name="category" required maxlength="60" list="categories-list-edit"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                    <datalist id="categories-list-edit">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="edit-icon">Icon URL</label>
                    <input id="edit-icon" name="icon" type="text" inputmode="url" autocomplete="off" placeholder="https://example.com/icon.png"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="edit-description">Description</label>
                    <textarea id="edit-description" name="description" rows="3" maxlength="500"
                        class="w-full resize-none rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-400" for="edit-status">Status</label>
                    <select id="edit-status" name="status"
                        class="w-full rounded-xl border border-white/10 bg-black/30 px-3 py-2 text-sm text-[#e8edf4] outline-none focus:border-violet-500/40 focus:ring-2 focus:ring-violet-500/20">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-edit')"
                        class="rounded-xl border border-white/10 px-4 py-2 text-sm font-medium text-slate-400 transition duration-150 hover:border-white/20 hover:bg-white/5 hover:text-slate-200">Cancel</button>
                    <button type="submit"
                        class="inline-flex min-h-[2.5rem] min-w-[6rem] items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-[0_4px_20px_rgba(139,92,246,0.35)] transition duration-150 hover:brightness-110 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirmation --}}
    <div id="modal-delete" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeModal('modal-delete')"></div>
        <div class="relative z-10 w-full max-w-sm rounded-2xl border border-white/10 bg-[#0d1018] p-6 shadow-[0_24px_64px_rgba(0,0,0,0.6)]">
            <h2 id="modal-delete-title" class="text-lg font-bold text-[#e8edf4]">Remove tool</h2>
            <p id="delete-message" class="mt-2 text-sm text-slate-400">Are you sure you want to remove this tool from the catalog?</p>
            <form id="form-delete" method="POST" class="mt-6 flex justify-end gap-2" data-loading-form data-loading-label="Deleting…">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modal-delete')"
                    class="rounded-xl border border-white/10 px-4 py-2 text-sm font-medium text-slate-400 transition duration-150 hover:border-white/20 hover:bg-white/5 hover:text-slate-200">Cancel</button>
                <button type="submit"
                    class="inline-flex min-h-[2.5rem] min-w-[5.5rem] items-center justify-center gap-2 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-2 text-sm font-semibold text-rose-300 transition duration-150 hover:border-rose-500/50 hover:bg-rose-500/25 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70">Delete</button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const editBaseUrl = @json(url('/admin/tools'));
            const deleteBaseUrl = @json(url('/admin/tools'));

            function openModal(id) {
                const el = document.getElementById(id);
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
            function closeModal(id) {
                const el = document.getElementById(id);
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
            function openEditFromButton(btn) {
                const tool = JSON.parse(btn.getAttribute('data-tool'));
                document.getElementById('form-edit').action = editBaseUrl + '/' + tool.id;
                document.getElementById('edit-name').value = tool.name;
                document.getElementById('edit-category').value = tool.category;
                document.getElementById('edit-icon').value = tool.icon || '';
                document.getElementById('edit-description').value = tool.description || '';
                document.getElementById('edit-status').value = tool.status;
                openModal('modal-edit');
            }
            function openDeleteFromButton(btn) {
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                document.getElementById('form-delete').action = deleteBaseUrl + '/' + id;
                document.getElementById('delete-message').textContent =
                    'Remove “' + name + '” from the catalog? This cannot be undone.';
                openModal('modal-delete');
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    ['modal-add', 'modal-edit', 'modal-delete'].forEach(function(id) {
                        closeModal(id);
                    });
                }
            });

            var spinSvg = '<svg class="h-4 w-4 shrink-0 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var submit = form.querySelector('button[type="submit"]');
                    if (!submit || submit.disabled) return;
                    submit.disabled = true;
                    var label = form.getAttribute('data-loading-label') || 'Working…';
                    submit.innerHTML = spinSvg + '<span>' + label + '</span>';
                });
            });
        </script>
    @endpush
@endsection
