<script setup lang="ts">
import { CODE_LANGUAGE_OPTIONS, enhanceMarkdownCodeBlocks } from '@/lib/codeBlocks';
import {
    Bold,
    CheckSquare,
    Code,
    Columns2,
    Eye,
    FileCode2,
    Heading2,
    Heading3,
    Italic,
    Link2,
    List,
    ListOrdered,
    Maximize2,
    Minimize2,
    Minus,
    PenLine,
    Quote,
    Strikethrough,
    Table,
} from 'lucide-vue-next';
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        id?: string;
        placeholder?: string;
        rows?: number;
        required?: boolean;
    }>(),
    {
        id: 'markdown-editor',
        placeholder: 'Write in Markdown… Use ```php or the Code Block tool below for syntax-highlighted code snippets.',
        rows: 16,
        required: false,
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

type ViewMode = 'write' | 'split' | 'preview';

const viewMode = ref<ViewMode>('write');
const isFullscreen = ref(false);
const selectedLang = ref<string>(CODE_LANGUAGE_OPTIONS[0].value);
const textareaRef = ref<HTMLTextAreaElement | null>(null);
const previewRef = ref<HTMLElement | null>(null);

const previewHtml = ref<string>('');
const previewLoading = ref(false);
const previewError = ref<string | null>(null);
let debounceTimer: number | undefined;
let abortController: AbortController | null = null;

const wordCount = computed(() => {
    const trimmed = props.modelValue.trim();
    if (!trimmed) return 0;
    return trimmed.split(/\s+/).length;
});

const lineCount = computed(() => (props.modelValue ? props.modelValue.split(/\r\n|\r|\n/).length : 0));

const readingMinutes = computed(() => Math.max(1, Math.ceil(wordCount.value / 200)));

const getXsrfToken = (): string => {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

const fetchPreview = async (markdown: string) => {
    if (abortController) {
        abortController.abort();
    }
    abortController = new AbortController();
    previewLoading.value = true;
    previewError.value = null;

    try {
        const res = await fetch(route('control.articles.preview-markdown'), {
            method: 'POST',
            credentials: 'same-origin',
            signal: abortController.signal,
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-XSRF-TOKEN': getXsrfToken(),
            },
            body: JSON.stringify({ markdown }),
        });

        if (!res.ok) {
            throw new Error('Could not render preview.');
        }

        const data = (await res.json()) as { html?: string };
        previewHtml.value = data.html ?? '';
        await nextTick();
        enhanceMarkdownCodeBlocks(previewRef.value);
    } catch (err) {
        if ((err as Error).name !== 'AbortError') {
            previewError.value = 'Unable to render Markdown preview right now.';
        }
    } finally {
        previewLoading.value = false;
    }
};

watch(
    [() => props.modelValue, viewMode],
    ([markdown, mode]) => {
        if (mode === 'write') {
            return;
        }
        if (debounceTimer) {
            window.clearTimeout(debounceTimer);
        }
        debounceTimer = window.setTimeout(() => {
            fetchPreview(markdown);
        }, 200);
    },
    { immediate: false },
);

onBeforeUnmount(() => {
    if (debounceTimer) {
        window.clearTimeout(debounceTimer);
    }
    if (abortController) {
        abortController.abort();
    }
});

const updateValue = (nextValue: string, selectionStart: number, selectionEnd: number) => {
    emit('update:modelValue', nextValue);
    nextTick(() => {
        const el = textareaRef.value;
        if (!el) return;
        el.focus();
        el.setSelectionRange(selectionStart, selectionEnd);
    });
};

const wrapSelection = (before: string, after: string, fallback = 'text') => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const selected = value.slice(start, end);
    const content = selected || fallback;
    const nextValue = value.slice(0, start) + before + content + after + value.slice(end);
    const cursorStart = start + before.length;
    const cursorEnd = cursorStart + content.length;

    updateValue(nextValue, cursorStart, cursorEnd);
};

const prefixLine = (prefix: string, defaultText = '') => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const lineStart = value.lastIndexOf('\n', Math.max(0, start - 1)) + 1;
    const nextNewline = value.indexOf('\n', end);
    const lineEnd = nextNewline === -1 ? value.length : nextNewline;

    const block = value.slice(lineStart, lineEnd);
    if (!block.trim() && defaultText) {
        const inserted = prefix + defaultText;
        const nextValue = value.slice(0, lineStart) + inserted + value.slice(lineEnd);
        updateValue(nextValue, lineStart + prefix.length, lineStart + inserted.length);
        return;
    }

    const updatedLines = block
        .split('\n')
        .map((line) => (line.startsWith(prefix) ? line.slice(prefix.length) : `${prefix}${line}`))
        .join('\n');

    const nextValue = value.slice(0, lineStart) + updatedLines + value.slice(lineEnd);
    updateValue(nextValue, lineStart, lineStart + updatedLines.length);
};

const insertLink = () => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const selected = value.slice(start, end) || 'link text';
    const snippet = `[${selected}](https://)`;
    const nextValue = value.slice(0, start) + snippet + value.slice(end);
    const urlPos = start + selected.length + 3;
    updateValue(nextValue, urlPos, urlPos + 'https://'.length);
};

const insertTable = () => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const needsLeadingNewline = start > 0 && value[start - 1] !== '\n' ? '\n\n' : start > 0 && value[start - 2] !== '\n' ? '\n' : '';
    const tableMd = `${needsLeadingNewline}| Column 1 | Column 2 |\n| --- | --- |\n| Value 1 | Value 2 |\n\n`;
    const nextValue = value.slice(0, start) + tableMd + value.slice(end);
    const cursor = start + needsLeadingNewline.length + 2;
    updateValue(nextValue, cursor, cursor + 'Column 1'.length);
};

const insertDivider = () => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const snippet = (start > 0 ? '\n\n' : '') + '---\n\n';
    updateValue(value.slice(0, start) + snippet + value.slice(end), start + snippet.length, start + snippet.length);
};

const insertCodeBlock = () => {
    const el = textareaRef.value;
    const value = props.modelValue ?? '';
    if (!el) return;

    const langObj = CODE_LANGUAGE_OPTIONS.find((item) => item.value === selectedLang.value) ?? CODE_LANGUAGE_OPTIONS[0];
    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const selected = value.slice(start, end);
    const body = selected ? `${selected.replace(/\n$/, '')}\n` : langObj.snippet;
    const prefix = start > 0 && value[start - 1] !== '\n' ? '\n\n' : '';
    const opening = `${prefix}\`\`\`${langObj.value}\n`;
    const closing = `\`\`\`\n\n`;
    const nextValue = value.slice(0, start) + opening + body + closing + value.slice(end);
    const codeStart = start + opening.length;
    updateValue(nextValue, codeStart, codeStart + body.length - 1);
};

const handleKeydown = (e: KeyboardEvent) => {
    const el = textareaRef.value;
    if (!el) return;

    if (e.key === 'Tab') {
        e.preventDefault();
        const value = props.modelValue ?? '';
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;

        if (start === end && !e.shiftKey) {
            const nextValue = value.slice(0, start) + '    ' + value.slice(end);
            updateValue(nextValue, start + 4, start + 4);
            return;
        }

        const lineStart = value.lastIndexOf('\n', Math.max(0, start - 1)) + 1;
        const nextNewline = value.indexOf('\n', end);
        const lineEnd = nextNewline === -1 ? value.length : nextNewline;
        const block = value.slice(lineStart, lineEnd);

        const updated = e.shiftKey
            ? block
                  .split('\n')
                  .map((line) => line.replace(/^ {1,4}/, ''))
                  .join('\n')
            : block
                  .split('\n')
                  .map((line) => `    ${line}`)
                  .join('\n');

        updateValue(value.slice(0, lineStart) + updated + value.slice(lineEnd), lineStart, lineStart + updated.length);
        return;
    }

    if (!(e.ctrlKey || e.metaKey)) return;

    const key = e.key.toLowerCase();
    if (key === 'b') {
        e.preventDefault();
        wrapSelection('**', '**', 'bold text');
    } else if (key === 'i') {
        e.preventDefault();
        wrapSelection('*', '*', 'italic text');
    } else if (key === 'k') {
        e.preventDefault();
        insertLink();
    } else if (key === 'e') {
        e.preventDefault();
        wrapSelection('`', '`', 'code');
    }
};

const onInput = (event: Event) => {
    const target = event.target as HTMLTextAreaElement;
    emit('update:modelValue', target.value);
};
</script>

<template>
    <div
        :class="
            isFullscreen
                ? 'fixed inset-3 z-50 flex flex-col overflow-hidden rounded-3xl border border-rule bg-paper shadow-2xl md:inset-6'
                : 'overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs'
        "
    >
        <!-- Top Formatting & Mode Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-rule bg-paper-muted px-3 py-2">
            <div class="flex flex-wrap items-center gap-1">
                <button
                    type="button"
                    title="Heading 2"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('## ', 'Heading')"
                >
                    <Heading2 class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Heading 3"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('### ', 'Subheading')"
                >
                    <Heading3 class="h-4 w-4" />
                </button>

                <span class="mx-1 h-4 w-px bg-rule" aria-hidden="true"></span>

                <button
                    type="button"
                    title="Bold (Ctrl+B)"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="wrapSelection('**', '**', 'bold text')"
                >
                    <Bold class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Italic (Ctrl+I)"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="wrapSelection('*', '*', 'italic text')"
                >
                    <Italic class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Strikethrough"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="wrapSelection('~~', '~~', 'text')"
                >
                    <Strikethrough class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Inline code (Ctrl+E)"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="wrapSelection('`', '`', 'code')"
                >
                    <Code class="h-4 w-4" />
                </button>

                <span class="mx-1 h-4 w-px bg-rule" aria-hidden="true"></span>

                <button
                    type="button"
                    title="Bullet list"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('- ', 'List item')"
                >
                    <List class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Numbered list"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('1. ', 'List item')"
                >
                    <ListOrdered class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Task checklist"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('- [ ] ', 'Task item')"
                >
                    <CheckSquare class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Blockquote"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="prefixLine('> ', 'Quote')"
                >
                    <Quote class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Insert link (Ctrl+K)"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="insertLink"
                >
                    <Link2 class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Insert table"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="insertTable"
                >
                    <Table class="h-4 w-4" />
                </button>
                <button
                    type="button"
                    title="Horizontal rule"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="insertDivider"
                >
                    <Minus class="h-4 w-4" />
                </button>

                <span class="mx-1 h-4 w-px bg-rule" aria-hidden="true"></span>

                <!-- Language Picker & Code Block Button -->
                <div class="inline-flex items-center gap-1 rounded-full border border-rule bg-paper px-1.5 py-0.5">
                    <select
                        v-model="selectedLang"
                        aria-label="Code block language"
                        class="h-7 bg-transparent px-1.5 font-mono text-xs text-ink focus:outline-none"
                    >
                        <option v-for="lang in CODE_LANGUAGE_OPTIONS" :key="lang.value" :value="lang.value" class="bg-paper text-ink">
                            {{ lang.label }}
                        </option>
                    </select>
                    <button
                        type="button"
                        class="inline-flex h-7 items-center gap-1 rounded-full bg-accent-soft px-2.5 text-xs font-semibold text-accent-hover transition-colors hover:bg-primary hover:text-primary-foreground"
                        @click="insertCodeBlock"
                    >
                        <FileCode2 class="h-3.5 w-3.5" />
                        <span>Code</span>
                    </button>
                </div>
            </div>

            <!-- View Mode & Fullscreen Controls -->
            <div class="flex items-center gap-1.5">
                <div class="inline-flex rounded-full border border-rule bg-paper p-0.5">
                    <button
                        type="button"
                        class="inline-flex h-7 items-center gap-1 rounded-full px-2.5 text-xs font-medium transition-colors"
                        :class="viewMode === 'write' ? 'bg-primary text-primary-foreground' : 'text-ink-muted hover:text-ink'"
                        @click="viewMode = 'write'"
                    >
                        <PenLine class="h-3 w-3" />
                        <span>Write</span>
                    </button>
                    <button
                        type="button"
                        class="hidden h-7 items-center gap-1 rounded-full px-2.5 text-xs font-medium transition-colors sm:inline-flex"
                        :class="viewMode === 'split' ? 'bg-primary text-primary-foreground' : 'text-ink-muted hover:text-ink'"
                        @click="viewMode = 'split'"
                    >
                        <Columns2 class="h-3 w-3" />
                        <span>Split</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-7 items-center gap-1 rounded-full px-2.5 text-xs font-medium transition-colors"
                        :class="viewMode === 'preview' ? 'bg-primary text-primary-foreground' : 'text-ink-muted hover:text-ink'"
                        @click="viewMode = 'preview'"
                    >
                        <Eye class="h-3 w-3" />
                        <span>Preview</span>
                    </button>
                </div>

                <button
                    type="button"
                    :title="isFullscreen ? 'Exit fullscreen' : 'Fullscreen editor'"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-rule bg-paper text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                    @click="isFullscreen = !isFullscreen"
                >
                    <Minimize2 v-if="isFullscreen" class="h-3.5 w-3.5" />
                    <Maximize2 v-else class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>

        <!-- Write / Split / Preview Body -->
        <div
            :class="[
                isFullscreen ? 'min-h-0 flex-1' : '',
                viewMode === 'split' ? 'grid grid-cols-1 divide-y divide-rule md:grid-cols-2 md:divide-x md:divide-y-0' : '',
            ]"
        >
            <div v-show="viewMode !== 'preview'" :class="isFullscreen ? 'flex h-full flex-col' : ''">
                <textarea
                    :id="id"
                    ref="textareaRef"
                    :value="modelValue"
                    :rows="rows"
                    :required="required"
                    :placeholder="placeholder"
                    spellcheck="true"
                    :class="[
                        'w-full resize-y bg-paper p-4 font-mono text-[13px] leading-relaxed text-ink placeholder:text-ink-muted focus:outline-none',
                        isFullscreen ? 'min-h-0 flex-1 resize-none' : 'min-h-[340px]',
                    ]"
                    @input="onInput"
                    @keydown="handleKeydown"
                />
            </div>

            <div
                v-show="viewMode !== 'write'"
                :class="[
                    'overflow-y-auto bg-paper p-5',
                    isFullscreen ? 'h-full' : 'min-h-[340px] max-h-[540px]',
                ]"
            >
                <div v-if="previewLoading" class="mb-2 font-mono text-[11px] text-ink-muted">Rendering preview…</div>
                <div v-if="previewError" class="rounded-xl border border-destructive/30 bg-google-red-soft px-3 py-2 text-xs text-destructive">
                    {{ previewError }}
                </div>
                <div
                    v-if="previewHtml"
                    ref="previewRef"
                    class="markdown-prose text-sm"
                    v-html="previewHtml"
                />
                <p v-else-if="!previewLoading" class="text-sm text-ink-muted">
                    Nothing to preview yet. Start typing Markdown or insert a code block.
                </p>
            </div>
        </div>

        <!-- Bottom Editor Status Bar -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-rule bg-paper-muted px-4 py-2 font-mono text-[11px] text-ink-muted">
            <div class="flex flex-wrap items-center gap-3">
                <span>{{ wordCount }} words</span>
                <span>{{ lineCount }} lines</span>
                <span>~{{ readingMinutes }} min read</span>
            </div>
            <span>Tab indents · GFM tables &amp; highlighted code supported · Raw HTML stripped safely</span>
        </div>
    </div>
</template>
