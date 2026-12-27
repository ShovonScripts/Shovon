import hljs from 'highlight.js/lib/core';
import bash from 'highlight.js/lib/languages/bash';
import css from 'highlight.js/lib/languages/css';
import diff from 'highlight.js/lib/languages/diff';
import javascript from 'highlight.js/lib/languages/javascript';
import json from 'highlight.js/lib/languages/json';
import markdown from 'highlight.js/lib/languages/markdown';
import nginx from 'highlight.js/lib/languages/nginx';
import php from 'highlight.js/lib/languages/php';
import plaintext from 'highlight.js/lib/languages/plaintext';
import python from 'highlight.js/lib/languages/python';
import sql from 'highlight.js/lib/languages/sql';
import typescript from 'highlight.js/lib/languages/typescript';
import xml from 'highlight.js/lib/languages/xml';
import yaml from 'highlight.js/lib/languages/yaml';

hljs.registerLanguage('php', php);
hljs.registerLanguage('javascript', javascript);
hljs.registerLanguage('js', javascript);
hljs.registerLanguage('typescript', typescript);
hljs.registerLanguage('ts', typescript);
hljs.registerLanguage('xml', xml);
hljs.registerLanguage('html', xml);
hljs.registerLanguage('css', css);
hljs.registerLanguage('sql', sql);
hljs.registerLanguage('bash', bash);
hljs.registerLanguage('sh', bash);
hljs.registerLanguage('shell', bash);
hljs.registerLanguage('python', python);
hljs.registerLanguage('py', python);
hljs.registerLanguage('json', json);
hljs.registerLanguage('yaml', yaml);
hljs.registerLanguage('yml', yaml);
hljs.registerLanguage('markdown', markdown);
hljs.registerLanguage('md', markdown);
hljs.registerLanguage('diff', diff);
hljs.registerLanguage('nginx', nginx);
hljs.registerLanguage('plaintext', plaintext);
hljs.registerLanguage('text', plaintext);

export interface CodeLanguageOption {
    label: string;
    value: string;
    snippet: string;
}

export const CODE_LANGUAGE_OPTIONS: CodeLanguageOption[] = [
    { label: 'PHP', value: 'php', snippet: "<?php\n\nreturn 'Hello, world';\n" },
    { label: 'JavaScript', value: 'javascript', snippet: "export function greet(name) {\n  return `Hello, ${name}`;\n}\n" },
    { label: 'TypeScript', value: 'typescript', snippet: "export const greet = (name: string): string => `Hello, ${name}`;\n" },
    { label: 'HTML / Blade', value: 'html', snippet: "<section class=\"card\">\n  <h2>Title</h2>\n</section>\n" },
    { label: 'CSS', value: 'css', snippet: ".card {\n  border-radius: 1.5rem;\n}\n" },
    { label: 'SQL', value: 'sql', snippet: "SELECT id, title, published_at\nFROM articles\nWHERE status = 'published';\n" },
    { label: 'Bash / CLI', value: 'bash', snippet: "php artisan migrate --force\n" },
    { label: 'Python', value: 'python', snippet: "def greet(name: str) -> str:\n    return f\"Hello, {name}\"\n" },
    { label: 'JSON', value: 'json', snippet: "{\n  \"status\": \"ok\"\n}\n" },
    { label: 'YAML', value: 'yaml', snippet: "app:\n  env: production\n" },
    { label: 'Diff', value: 'diff', snippet: "- old line\n+ new line\n" },
    { label: 'Plain Text', value: 'text', snippet: "Plain text block\n" },
];

function formatLanguageLabel(codeEl: HTMLElement): string {
    const langClass = Array.from(codeEl.classList).find((cls) => cls.startsWith('language-'));
    if (!langClass) {
        return 'Code';
    }
    const raw = langClass.replace('language-', '').toLowerCase();
    const map: Record<string, string> = {
        php: 'PHP',
        js: 'JavaScript',
        javascript: 'JavaScript',
        ts: 'TypeScript',
        typescript: 'TypeScript',
        html: 'HTML',
        xml: 'HTML / XML',
        css: 'CSS',
        sql: 'SQL',
        sh: 'Bash',
        shell: 'Bash',
        bash: 'Bash',
        py: 'Python',
        python: 'Python',
        json: 'JSON',
        yml: 'YAML',
        yaml: 'YAML',
        md: 'Markdown',
        markdown: 'Markdown',
        diff: 'Diff',
        nginx: 'Nginx',
        plaintext: 'Text',
        text: 'Text',
    };

    return map[raw] ?? raw.toUpperCase();
}

export function enhanceMarkdownCodeBlocks(container: HTMLElement | null): void {
    if (!container) {
        return;
    }

    const preElements = Array.from(container.querySelectorAll('pre'));
    for (const pre of preElements) {
        if (pre.parentElement?.classList.contains('markdown-code-shell')) {
            continue;
        }

        const codeEl = pre.querySelector('code');
        const label = codeEl ? formatLanguageLabel(codeEl) : 'Code';

        if (codeEl && !codeEl.classList.contains('hljs')) {
            try {
                const langClass = Array.from(codeEl.classList).find((cls) => cls.startsWith('language-'));
                const langName = langClass ? langClass.replace('language-', '').toLowerCase() : '';
                if (!langName || hljs.getLanguage(langName)) {
                    hljs.highlightElement(codeEl);
                }
            } catch {
                // Leave raw escaped code intact if highlighting fails.
            }
        }

        const shell = document.createElement('div');
        shell.className = 'markdown-code-shell';

        const header = document.createElement('div');
        header.className = 'markdown-code-header';

        const langSpan = document.createElement('span');
        langSpan.className = 'markdown-code-lang';
        langSpan.textContent = label;

        const copyBtn = document.createElement('button');
        copyBtn.type = 'button';
        copyBtn.className = 'markdown-copy-btn';
        copyBtn.textContent = 'Copy';
        copyBtn.setAttribute('aria-label', `Copy ${label} code snippet`);

        let resetTimer: number | undefined;
        copyBtn.addEventListener('click', async () => {
            const text = codeEl?.textContent ?? pre.textContent ?? '';
            try {
                await navigator.clipboard.writeText(text);
                copyBtn.textContent = 'Copied!';
                if (resetTimer) {
                    window.clearTimeout(resetTimer);
                }
                resetTimer = window.setTimeout(() => {
                    copyBtn.textContent = 'Copy';
                }, 1800);
            } catch {
                copyBtn.textContent = 'Copy failed';
                resetTimer = window.setTimeout(() => {
                    copyBtn.textContent = 'Copy';
                }, 1800);
            }
        });

        header.appendChild(langSpan);
        header.appendChild(copyBtn);

        pre.parentNode?.insertBefore(shell, pre);
        shell.appendChild(header);
        shell.appendChild(pre);
    }
}
