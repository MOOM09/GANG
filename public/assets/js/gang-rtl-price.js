(() => {
    'use strict';
    // Style explicit currency amounts only. Never infer amounts from IDs or counts.
    // Includes live prices inserted by booking forms, assistant and maps.
    const number = '[+−-]?[0-9٠-٩۰-۹]+(?:[.,٬٫][0-9٠-٩۰-۹]+)*';
    const currency = '(?:JOD|USD|د\\s*\\.\\s*أ\\.?|دينار(?:\\s+أردني)?|دولار(?:\\s+أمريكي)?|\\$)';
    const pattern = new RegExp(`${number}[^\\S\\r\\n]*${currency}(?![A-Za-z\\p{L}])|${currency}[^\\S\\r\\n]*${number}`, 'giu');
    const excluded = 'script,style,textarea,input,select,option,pre,code,svg,math,template,noscript,[contenteditable],.gang-money,[data-no-money-style],.leaflet-control-attribution,[aria-hidden="true"]';
    const existing = '.price,.home-court-price,.cb-court-price,.court-price-list dd,.court-booking-price strong,.booking-live-total > strong,.visa-order-amount > strong,.game-detail-price-row > strong,.court-price strong,.court-prices strong,.assistant-rate > strong';
    function decorate(node) {
        const parent = node.parentElement;
        if (!parent || parent.closest(excluded) || parent.closest(existing)) return;
        const source = node.nodeValue || '';
        pattern.lastIndex = 0;
        if (!pattern.test(source)) return;
        pattern.lastIndex = 0;
        const fragment = document.createDocumentFragment();
        let offset = 0;
        for (const match of source.matchAll(pattern)) {
            fragment.append(document.createTextNode(source.slice(offset, match.index)));
            const span = document.createElement('bdi');
            span.className = 'gang-money';
            span.dir = 'auto';
            span.textContent = match[0];
            fragment.append(span);
            offset = match.index + match[0].length;
        }
        fragment.append(document.createTextNode(source.slice(offset)));
        node.replaceWith(fragment);
    }
    function scan(root) {
        if (!root.isConnected) return;
        if (root.nodeType === Node.TEXT_NODE) { decorate(root); return; }
        if (root.nodeType !== Node.ELEMENT_NODE || root.closest(excluded)) return;
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach(decorate);
    }
    function init() {
        scan(document.body);
        const observer = new MutationObserver(records => {
            // Our own spans are ignored; no recursive decoration.
            for (const record of records) {
                if (record.type === 'characterData') scan(record.target);
                else record.addedNodes.forEach(scan);
            }
        });
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
    else init();
})();
