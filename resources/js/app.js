import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Prevent selection, context-menu, drag, and clipboard copy on protected tracking numbers
const isProtectedResiTarget = (target) => target instanceof Element && target.closest('.no-copy-resi') !== null;

['selectstart', 'contextmenu', 'dragstart'].forEach((eventName) => {
    document.addEventListener(eventName, (event) => {
        if (isProtectedResiTarget(event.target)) {
            event.preventDefault();
        }
    });
});

['copy', 'cut'].forEach((eventName) => {
    document.addEventListener(eventName, (event) => {
        if (isProtectedResiTarget(event.target)) {
            event.preventDefault();
            return;
        }
        const selection = window.getSelection();
        if (!selection || selection.isCollapsed) {
            return;
        }
        const protectedEls = document.querySelectorAll('.no-copy-resi');
        for (const el of protectedEls) {
            if (selection.containsNode(el, true)) {
                event.preventDefault();
                return;
            }
        }
    });
});
