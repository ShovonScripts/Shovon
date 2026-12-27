import { router } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted } from 'vue';

export function useUnsavedChanges(isDirty: () => boolean, message = 'You have unsaved changes. Leave without saving?') {
    let removeRouterListener: (() => void) | null = null;

    const handleBeforeUnload = (event: BeforeUnloadEvent) => {
        if (!isDirty()) return;
        event.preventDefault();
        event.returnValue = '';
    };

    onMounted(() => {
        window.addEventListener('beforeunload', handleBeforeUnload);
        removeRouterListener = router.on('before', (event) => {
            const visitMethod = (event.detail?.visit?.method ?? 'get').toLowerCase();
            if (visitMethod !== 'get' || !isDirty()) {
                return;
            }
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    onBeforeUnmount(() => {
        window.removeEventListener('beforeunload', handleBeforeUnload);
        removeRouterListener?.();
    });
}
