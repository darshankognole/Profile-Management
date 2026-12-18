
<?php
/**
 * Global Loading Component
 *
 * Displays a full-screen loading overlay.
 * Included once through the common footer.
 */
?>

<div
    id="globalLoader"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/30"
    role="status"
    aria-live="polite"
    aria-hidden="true"
>
    <div class="flex flex-col items-center gap-3 rounded-xl bg-white px-8 py-6 shadow-xl">

        <!-- Spinner -->
        <div
            class="h-12 w-12 animate-spin rounded-full border-4 border-stone-200 border-t-blue-600"
            aria-hidden="true"
        ></div>

        <!-- Loading message -->
        <p
            id="loaderMessage"
            class="text-sm font-medium text-stone-700"
        >
            Please wait...
        </p>

    </div>
</div>
