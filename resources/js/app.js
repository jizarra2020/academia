import Plyr from 'plyr';
window.Plyr = Plyr;

document.addEventListener('alpine:init', () => {
    Alpine.data('richTextFormatter', () => ({
        init() {
            this.format();
            
            document.addEventListener('livewire:navigated', () => {
                setTimeout(() => this.format(), 10);
            });
            
            if (window.Livewire) {
                Livewire.hook('morph.updated', () => {
                    setTimeout(() => this.format(), 10);
                });
            }
        },
        format() {
            this.$el.querySelectorAll('pre').forEach((preElement) => {
                if (preElement.closest('.enhanced-code-block')) return;

                const codeEl = preElement.querySelector('code');
                const langClass = codeEl ? [...codeEl.classList].find(c => c.startsWith('language-')) : null;
                const lang = langClass ? langClass.replace('language-', '') : 'text';
                const rawCode = (codeEl ? codeEl.innerText : preElement.innerText).trimEnd();

                const wrapper = document.createElement('div');
                wrapper.className = 'enhanced-code-block my-6 rounded-xl overflow-hidden shadow-2xl border border-white/10 font-mono text-sm flex flex-col';
                wrapper.setAttribute('x-data', '{ copied: false }');
                wrapper.style.cssText = 'background:#1e1e1e;';

                const header = document.createElement('div');
                header.style.cssText = 'display:flex;justify-content:space-between;align-items:center;padding:8px 16px;background:#2d2d2d;border-bottom:1px solid rgba(255,255,255,0.08);user-select:none;';
                header.innerHTML = `
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:12px;height:12px;border-radius:50%;background:#ff5f56;"></div>
                        <div style="width:12px;height:12px;border-radius:50%;background:#ffbd2e;"></div>
                        <div style="width:12px;height:12px;border-radius:50%;background:#27c93f;"></div>
                        <span style="margin-left:12px;font-size:11px;font-weight:700;color:#6a9955;text-transform:uppercase;letter-spacing:.12em;">${lang}</span>
                    </div>
                    <button type="button" @click="
                        navigator.clipboard.writeText($refs.code.innerText);
                        copied = true;
                        setTimeout(() => copied = false, 2000);
                    " style="display:flex;align-items:center;gap:6px;color:#858585;font-size:11px;font-weight:700;padding:4px 8px;border-radius:4px;border:none;background:transparent;cursor:pointer;transition:color .15s,background .15s;"
                       onmouseover="this.style.color='#d4d4d4';this.style.background='rgba(255,255,255,0.06)';"
                       onmouseout="this.style.color='#858585';this.style.background='transparent';">
                        <ion-icon :name="copied ? 'checkmark-outline' : 'copy-outline'" style="font-size:14px;"></ion-icon>
                        <span x-text="copied ? 'Copiado!' : 'Copiar'"></span>
                    </button>
                `;

                const body = document.createElement('div');
                body.style.cssText = 'display:flex;width:100%;overflow:hidden;';

                const gutterCol = document.createElement('div');
                gutterCol.style.cssText = 'flex-shrink:0;min-width:3.2rem;padding:16px 12px 16px 0;text-align:right;color:#495868;font-size:13px;line-height:1.75;background:#1e1e1e;border-right:1px solid rgba(255,255,255,0.06);user-select:none;';

                const codeScroll = document.createElement('div');
                codeScroll.style.cssText = 'overflow-x:auto;width:100%;';

                const indentSize = detectIndentSize(rawCode);

                const codeContainer = document.createElement('div');
                codeContainer.setAttribute('x-ref', 'code');
                codeContainer.style.cssText = [
                    'padding:16px 20px',
                    'min-width:max-content',
                    'font-size:13px',
                    'line-height:1.75',
                    `font-family:'Fira Code','Cascadia Code','JetBrains Mono',Consolas,monospace`,
                    'white-space:pre',
                    'color:#d4d4d4',
                    'outline:none',
                    'tab-size:' + indentSize,
                    '-moz-tab-size:' + indentSize,
                ].join(';');
                codeContainer.setAttribute('contenteditable', 'true');
                codeContainer.setAttribute('spellcheck', 'false');

                const highlighted = syntaxHighlight(rawCode, lang);
                codeContainer.innerHTML = addIndentGuides(rawCode, highlighted, indentSize);

                const lines = rawCode.split('\n');
                gutterCol.innerHTML = lines.map((_, i) =>
                    `<div style="padding-right:16px;">${i + 1}</div>`
                ).join('');

                codeContainer.addEventListener('input', () => {
                    const count = codeContainer.innerText.split('\n').length;
                    gutterCol.innerHTML = Array.from({length: count || 1}, (_, i) =>
                        `<div style="padding-right:16px;">${i + 1}</div>`
                    ).join('');
                });

                codeScroll.appendChild(codeContainer);
                body.appendChild(gutterCol);
                body.appendChild(codeScroll);

                wrapper.appendChild(header);
                wrapper.appendChild(body);

                preElement.parentNode.replaceChild(wrapper, preElement);
            });

            function detectIndentSize(code) {
                const lines = code.split('\n');
                const counts = { 2: 0, 4: 0 };
                for (const line of lines) {
                    const m = line.match(/^( +)/);
                    if (m) {
                        const spaces = m[1].length;
                        if (spaces % 4 === 0) { counts[4]++; }
                        else if (spaces % 2 === 0) { counts[2]++; }
                    }
                }
                return counts[4] >= counts[2] ? 4 : 2;
            }

            function addIndentGuides(rawCode, highlightedHtml, indentSize) {
                const rawLines = rawCode.split('\n');
                const htmlLines = highlightedHtml.split('\n');

                return rawLines.map((rawLine, i) => {
                    const htmlLine = htmlLines[i] !== undefined ? htmlLines[i] : '';

                    const leadingMatch = rawLine.match(/^( *)/);
                    const leadingSpaces = leadingMatch ? leadingMatch[1].length : 0;
                    const levels = Math.floor(leadingSpaces / indentSize);

                    if (levels === 0) { return htmlLine; }

                    let guides = '';
                    for (let lvl = 0; lvl < levels; lvl++) {
                        guides += `<span style="display:inline-block;width:${indentSize}ch;height:1.75em;border-left:1px solid rgba(255,255,255,0.13);vertical-align:top;flex-shrink:0;"></span>`;
                    }

                    const replaced = levels * indentSize;
                    const stripped = htmlLine.replace(new RegExp(`^ {${replaced}}`), '');

                    const remainder = leadingSpaces - replaced;
                    const extra = remainder > 0 ? ' '.repeat(remainder) : '';

                    return guides + extra + stripped;
                }).join('\n');
            }

            function syntaxHighlight(code, lang) {
                const esc = s => s
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');

                const C = {
                    keyword:    '#569cd6',   
                    keyword2:   '#c586c0',   
                    type:       '#4ec9b0',  
                    func:       '#dcdcaa',  
                    string:     '#ce9178',  
                    number:     '#b5cea8',  
                    comment:    '#6a9955',   
                    operator:   '#d4d4d4',  
                    variable:   '#9cdcfe',  
                    builtin:    '#4ec9b0', 
                    tag:        '#4ec9b0',  
                    attr:       '#9cdcfe',   
                    punctuation:'#d4d4d4',  
                    decorator:  '#dcdcaa',  
                    constant:   '#4fc1ff',   
                    this_self:  '#569cd6',   
                    plain:      '#d4d4d4',
                };

                const span = (color, text) => `<span style="color:${color}">${text}</span>`;
                const rules = getHighlightRules(lang, C, esc, span);
                return tokenize(code, rules, C, esc, span);
            }

            function getHighlightRules(lang, C, esc, span) {
                const jsKeywords = /\b(var|let|const|function|return|if|else|for|while|do|switch|case|break|continue|new|delete|typeof|instanceof|in|of|class|extends|import|export|default|from|async|await|try|catch|finally|throw|void|yield|static|get|set|super|this|null|undefined|true|false)\b/g;
                const phpKeywords = /\b(function|return|if|else|elseif|for|foreach|while|do|switch|case|break|continue|class|extends|implements|interface|trait|abstract|final|public|protected|private|static|new|throw|try|catch|finally|namespace|use|const|echo|print|array|list|match|fn|null|true|false|instanceof|yield|from)\b/g;
                const pyKeywords  = /\b(def|class|return|if|elif|else|for|while|break|continue|import|from|as|pass|raise|try|except|finally|with|lambda|yield|and|or|not|in|is|True|False|None|global|nonlocal|del|assert|async|await)\b/g;
                const genericKw   = /\b(if|else|for|while|do|return|break|continue|switch|case|class|function|var|let|const|new|import|export|default|null|true|false|undefined)\b/g;

                const l = lang.toLowerCase();

                if (l === 'js' || l === 'javascript' || l === 'ts' || l === 'typescript') {
                    return [
                        { type: 'comment_block', re: /\/\*[\s\S]*?\*\//g, color: C.comment },
                        { type: 'comment_line',  re: /\/\/.*/g,           color: C.comment },
                        { type: 'string',        re: /`[\s\S]*?`|"(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'/g, color: C.string },
                        { type: 'number',        re: /\b\d+(\.\d+)?\b/g,  color: C.number },
                        { type: 'keyword',       re: jsKeywords,           color: C.keyword },
                        { type: 'this',          re: /\bthis\b/g,          color: C.this_self },
                        { type: 'func',          re: /\b([a-zA-Z_$][a-zA-Z0-9_$]*)\s*(?=\()/g, color: C.func },
                        { type: 'const_upper',   re: /\b[A-Z_][A-Z0-9_]{2,}\b/g, color: C.constant },
                    ];
                }
                if (l === 'php') {
                    return [
                        { type: 'comment_block', re: /\/\*[\s\S]*?\*\//g, color: C.comment },
                        { type: 'comment_line',  re: /\/\/.*|#.*/g,       color: C.comment },
                        { type: 'string',        re: /"(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'/g, color: C.string },
                        { type: 'variable',      re: /\$[a-zA-Z_]\w*/g,   color: C.variable },
                        { type: 'number',        re: /\b\d+(\.\d+)?\b/g,  color: C.number },
                        { type: 'keyword',       re: phpKeywords,          color: C.keyword },
                        { type: 'tag',           re: /<\?php|<\?=|\?>/g,  color: C.keyword2 },
                        { type: 'func',          re: /\b([a-zA-Z_]\w*)\s*(?=\()/g, color: C.func },
                    ];
                }
                if (l === 'python' || l === 'py') {
                    return [
                        { type: 'comment_line', re: /#.*/g,               color: C.comment },
                        { type: 'string',       re: /"""[\s\S]*?"""|'''[\s\S]*?'''|"(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'/g, color: C.string },
                        { type: 'number',       re: /\b\d+(\.\d+)?\b/g,   color: C.number },
                        { type: 'decorator',    re: /@[a-zA-Z_]\w*/g,     color: C.decorator },
                        { type: 'keyword',      re: pyKeywords,            color: C.keyword },
                        { type: 'builtin',      re: /\b(print|len|range|type|int|str|float|list|dict|tuple|set|bool|input|open|super|property|classmethod|staticmethod)\b/g, color: C.builtin },
                        { type: 'func',         re: /\b([a-zA-Z_]\w*)\s*(?=\()/g, color: C.func },
                    ];
                }
                if (l === 'html' || l === 'blade') {
                    return [
                        { type: 'comment_block', re: /<!--[\s\S]*?-->/g,  color: C.comment },
                        { type: 'string',        re: /"[^"]*"|'[^']*'/g,  color: C.string },
                        { type: 'tag',           re: /<\/?[a-zA-Z][a-zA-Z0-9:-]*(?=[\s>\/])/g, color: C.tag },
                        { type: 'attr',          re: /\b([a-zA-Z:@_\-\.]+)(?=\s*=)/g, color: C.attr },
                        { type: 'blade_dir',     re: /@[a-zA-Z]+/g,       color: C.keyword2 },
                        { type: 'entity',        re: /&[a-zA-Z]+;|&#\d+;/g, color: C.string },
                    ];
                }
                if (l === 'css' || l === 'scss' || l === 'sass') {
                    return [
                        { type: 'comment_block', re: /\/\*[\s\S]*?\*\//g, color: C.comment },
                        { type: 'string',        re: /"[^"]*"|'[^']*'/g,  color: C.string },
                        { type: 'selector',      re: /[.#]?[a-zA-Z][a-zA-Z0-9_-]*(?=\s*\{)/g, color: C.func },
                        { type: 'property',      re: /[a-z-]+(?=\s*:)/g,  color: C.variable },
                        { type: 'value_color',   re: /#[0-9a-fA-F]{3,8}\b/g, color: C.string },
                        { type: 'number',        re: /\b\d+(\.\d+)?(px|em|rem|%|vh|vw|s|ms)?\b/g, color: C.number },
                        { type: 'atrule',        re: /@[a-zA-Z-]+/g,      color: C.keyword },
                    ];
                }
                if (l === 'sql') {
                    return [
                        { type: 'comment_line',  re: /--.*|#.*/g,          color: C.comment },
                        { type: 'comment_block', re: /\/\*[\s\S]*?\*\//g,  color: C.comment },
                        { type: 'string',        re: /'(?:[^'\\]|\\.)*'/g, color: C.string },
                        { type: 'keyword',       re: /\b(SELECT|FROM|WHERE|JOIN|LEFT|RIGHT|INNER|OUTER|ON|GROUP BY|ORDER BY|HAVING|LIMIT|INSERT|INTO|VALUES|UPDATE|SET|DELETE|CREATE|TABLE|ALTER|DROP|INDEX|PRIMARY|KEY|FOREIGN|REFERENCES|NOT NULL|DEFAULT|AUTO_INCREMENT|AND|OR|NOT|IN|LIKE|IS|NULL|AS|DISTINCT|UNION|ALL|EXISTS|BETWEEN|CASE|WHEN|THEN|ELSE|END)\b/gi, color: C.keyword },
                        { type: 'func',          re: /\b(COUNT|SUM|AVG|MIN|MAX|COALESCE|IFNULL|NOW|DATE|CONCAT|SUBSTRING|LENGTH|UPPER|LOWER|TRIM|CAST|CONVERT)\b/gi, color: C.func },
                        { type: 'number',        re: /\b\d+(\.\d+)?\b/g,   color: C.number },
                    ];
                }
                if (l === 'bash' || l === 'sh' || l === 'shell') {
                    return [
                        { type: 'comment_line', re: /#.*/g,                color: C.comment },
                        { type: 'string',       re: /"(?:[^"\\]|\\.)*"|'[^']*'/g, color: C.string },
                        { type: 'variable',     re: /\$\{?[a-zA-Z_]\w*\}?/g, color: C.variable },
                        { type: 'keyword',      re: /\b(if|then|else|elif|fi|for|do|done|while|case|esac|in|function|return|export|local|echo|source|cd|ls|mkdir|rm|cp|mv|grep|sed|awk|cat)\b/g, color: C.keyword },
                        { type: 'number',       re: /\b\d+\b/g,            color: C.number },
                    ];
                }
                if (l === 'json') {
                    return [
                        { type: 'key',     re: /"[^"]*"\s*(?=:)/g,        color: C.variable },
                        { type: 'string',  re: /:\s*"(?:[^"\\]|\\.)*"/g,  color: C.string },
                        { type: 'number',  re: /\b\d+(\.\d+)?\b/g,        color: C.number },
                        { type: 'bool',    re: /\b(true|false|null)\b/g,   color: C.keyword },
                    ];
                }
                return [
                    { type: 'comment_block', re: /\/\*[\s\S]*?\*\//g,     color: C.comment },
                    { type: 'comment_line',  re: /\/\/.*|#.*/g,           color: C.comment },
                    { type: 'string',        re: /"(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'|`[\s\S]*?`/g, color: C.string },
                    { type: 'number',        re: /\b\d+(\.\d+)?\b/g,      color: C.number },
                    { type: 'keyword',       re: genericKw,                color: C.keyword },
                ];
            }

            function tokenize(code, rules, C, esc, span) {
                const tokens = [];

                rules.forEach(rule => {
                    const re = new RegExp(rule.re.source, rule.re.flags.includes('g') ? rule.re.flags : rule.re.flags + 'g');
                    re.lastIndex = 0;
                    let m;
                    while ((m = re.exec(code)) !== null) {
                        tokens.push({ start: m.index, end: m.index + m[0].length, text: m[0], color: rule.color, type: rule.type });
                        if (m[0].length === 0) { re.lastIndex++; }
                    }
                });

                tokens.sort((a, b) => a.start - b.start || b.end - a.end);

                let result = '';
                let cursor = 0;

                for (const tok of tokens) {
                    if (tok.start < cursor) continue; 
                    if (tok.start > cursor) {
                        result += esc(code.slice(cursor, tok.start));
                    }
                    result += span(tok.color, esc(tok.text));
                    cursor = tok.end;
                }
                if (cursor < code.length) {
                    result += esc(code.slice(cursor));
                }

                return result;
            }
        }
    }));

    // Componente global para el modal de código
    Alpine.data('codeModal', () => ({
        isOpen: false,
        codeLang: 'php',
        codeContent: '',
        
        init() {
            this.$watch('isOpen', value => {
                if(value) {
                    this.codeContent = '';
                    this.codeLang = 'php';
                }
            });
        },

        insertCode() {
            if(!this.codeContent.trim()) return;
            window.dispatchEvent(new CustomEvent('insert-code-editor', {
                detail: {
                    lang: this.codeLang,
                    content: this.codeContent
                }
            }));
            this.isOpen = false;
        }
    }));

    // Componente global para el editor de texto enriquecido (Rich Editor)
    Alpine.data('contentEditor', (modelName = 'content') => ({
        imageModalOpen: false,
        imageSource: 'upload',
        imageUrl: '',
        imageWidth: '',
        imageHeight: '',
        savedRange: null,

        init() {
            this.$watch('$wire.' + modelName, value => {
                if (this.$refs.editor.innerHTML !== value) {
                    this.$refs.editor.innerHTML = value || '';
                }
            });

            window.addEventListener('insert-code-editor', (e) => {
                this.handleInsertCode(e.detail.lang, e.detail.content);
            });
        },

        handleImageUpload(e) {
            if (!this.imageModalOpen) return;

            let url = e.detail && e.detail.url ? e.detail.url : null;
            if (!url && Array.isArray(e.detail) && e.detail[0]) {
                url = e.detail[0].url || e.detail[0];
            } else if (!url && Array.isArray(e) && e[0]) {
                url = e[0].url || e[0];
            }

            if (url) {
                this.insertImageHTML(url);
            }
        },

        updateContent() {
            this.$wire.set(modelName, this.$refs.editor.innerHTML);
        },

        saveSelection() {
            const selection = window.getSelection();
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                if (this.$refs.editor.contains(range.commonAncestorContainer)) {
                    this.savedRange = range;
                }
            }
        },

        restoreSelection() {
            if (this.savedRange) {
                const selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(this.savedRange);
            } else {
                this.$refs.editor.focus();
            }
        },

        insertImageHTML(url) {
            this.restoreSelection();

            let style = '';
            if (this.imageWidth) style += `width: ${this.imageWidth}px; `;
            if (this.imageHeight) style += `height: ${this.imageHeight}px; `;

            const img = document.createElement('img');
            img.src = url;
            img.className = 'rounded-lg my-4 max-w-full';
            if (style) img.setAttribute('style', style);

            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                if (this.$refs.editor.contains(range.commonAncestorContainer)) {
                    range.deleteContents();
                    range.insertNode(img);
                    range.setStartAfter(img);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                } else {
                    this.$refs.editor.appendChild(img);
                }
            } else {
                this.$refs.editor.appendChild(img);
            }

            this.imageModalOpen = false;
            this.imageUrl = '';
            this.imageWidth = '';
            this.imageHeight = '';

            this.updateContent();
        },

        handleInsertCode(lang, content) {
            const pre  = document.createElement('pre');
            const code = document.createElement('code');
            code.className   = 'language-' + lang;
            code.textContent = content;
            pre.appendChild(code);

            this.restoreSelection();
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                if (this.$refs.editor.contains(range.commonAncestorContainer)) {
                    range.deleteContents();
                    range.insertNode(pre);
                    range.setStartAfter(pre);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                } else {
                    this.$refs.editor.appendChild(pre);
                }
            } else {
                this.$refs.editor.appendChild(pre);
            }

            const p  = document.createElement('p');
            const br = document.createElement('br');
            p.appendChild(br);
            if (pre.nextSibling) {
                pre.parentNode.insertBefore(p, pre.nextSibling);
            } else {
                pre.parentNode.appendChild(p);
            }

            this.updateContent();
        }
    }));
});