<div>
    <button wire:click="remove"
        class="px-2 py-2 mt-1 text-sm font-semibold text-red-600 border border-red-600 rounded hover:bg-red-600 hover:text-white">
        Hapus
        <div wire:loading
            class="animate-spin inline-block size-4 border-3 border-current border-t-transparent text-white-600 rounded-full dark:text-white-500"
            role="status" aria-label="loading">
            <span class="sr-only">Loading...</span>
        </div>
    </button>
</div>
