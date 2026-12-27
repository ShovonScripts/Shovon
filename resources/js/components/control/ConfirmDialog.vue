<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

withDefaults(
    defineProps<{
        open: boolean;
        title?: string;
        description: string;
        confirmLabel?: string;
        cancelLabel?: string;
        destructive?: boolean;
        busy?: boolean;
    }>(),
    {
        title: 'Confirm action',
        confirmLabel: 'Confirm',
        cancelLabel: 'Cancel',
        destructive: true,
        busy: false,
    },
);

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'confirm'): void;
}>();
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="rounded-3xl border border-rule bg-paper p-6">
            <DialogHeader>
                <DialogTitle class="font-display text-lg font-bold text-ink">{{ title }}</DialogTitle>
                <DialogDescription class="text-sm text-ink-muted">
                    {{ description }}
                </DialogDescription>
            </DialogHeader>

            <DialogFooter class="gap-2 pt-2">
                <Button type="button" variant="outline" :disabled="busy" @click="emit('update:open', false)">
                    {{ cancelLabel }}
                </Button>
                <Button type="button" :variant="destructive ? 'destructive' : 'default'" :disabled="busy" @click="emit('confirm')">
                    {{ confirmLabel }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
