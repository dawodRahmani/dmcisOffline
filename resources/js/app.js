import './bootstrap';
import $ from 'jquery';
window.$ = window.jQuery = $;

import 'select2';
import 'select2/dist/css/select2.min.css';

// Persian/Arabic number conversion function
window.convertPersianToEnglish = function(str) {
    if (!str || typeof str !== 'string') {
        return str;
    }
    
    const persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    const arabicNumbers = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    const englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    
    // Convert Persian and Arabic numbers to English
    for (let i = 0; i < persianNumbers.length; i++) {
        str = str.replace(new RegExp(persianNumbers[i], 'g'), englishNumbers[i]);
        str = str.replace(new RegExp(arabicNumbers[i], 'g'), englishNumbers[i]);
    }
    
    // Keep only numeric characters and decimal point
    str = str.replace(/[^0-9.]/g, '');
    
    // Handle multiple decimal points - keep only the first one
    const parts = str.split('.');
    if (parts.length > 2) {
        str = parts[0] + '.' + parts.slice(1).join('');
    }
    
    return str;
};

// Function to apply number conversion to an input
function applyNumberConversion(input) {
    if (input.dataset.numberConversionApplied) {
        return; // Already applied
    }
    
    input.dataset.numberConversionApplied = 'true';
    
    const handleInput = function(event) {
        const originalValue = this.value;
        const convertedValue = convertPersianToEnglish(originalValue);
        
        if (originalValue !== convertedValue) {
            // Store cursor position
            const cursorPosition = this.selectionStart;
            
            // Set the converted value
            this.value = convertedValue;
            
            // Restore cursor position (adjusting for any length changes)
            const lengthDiff = convertedValue.length - originalValue.length;
            this.setSelectionRange(cursorPosition + lengthDiff, cursorPosition + lengthDiff);
            
            // For Livewire components, we need to trigger multiple events
            setTimeout(() => {
                // Create and dispatch input event
                const inputEvent = new Event('input', { 
                    bubbles: true, 
                    cancelable: true,
                    composed: true
                });
                this.dispatchEvent(inputEvent);
                
                // Create and dispatch change event
                const changeEvent = new Event('change', { 
                    bubbles: true, 
                    cancelable: true 
                });
                this.dispatchEvent(changeEvent);
                
                // Also try to trigger Livewire directly if available
                if (window.Livewire && this.hasAttribute('wire:model')) {
                    const wireModel = this.getAttribute('wire:model');
                    if (wireModel) {
                        window.Livewire.find(this.closest('[wire\\:id]').getAttribute('wire:id')).set(wireModel, convertedValue);
                    }
                }
            }, 10);
        }
    };
    
    // Apply to multiple events to catch all input scenarios
    input.addEventListener('input', handleInput);
    input.addEventListener('keyup', handleInput);
    input.addEventListener('paste', function(e) {
        setTimeout(handleInput.bind(this), 1);
    });
    input.addEventListener('blur', handleInput);
}

// Auto-apply conversion to all number inputs
document.addEventListener('DOMContentLoaded', function() {
    // Apply to existing inputs
    const numberInputs = document.querySelectorAll('input[type="number"], input[data-convert-numbers]');
    numberInputs.forEach(applyNumberConversion);
    
    // Also handle dynamically added inputs (for Livewire components)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1) { // Element node
                    // Check the node itself
                    if (node.matches && (node.matches('input[type="number"]') || node.matches('input[data-convert-numbers]'))) {
                        applyNumberConversion(node);
                    }
                    
                    // Check child nodes
                    const inputs = node.querySelectorAll ? node.querySelectorAll('input[type="number"], input[data-convert-numbers]') : [];
                    inputs.forEach(applyNumberConversion);
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
});

// Also apply when Livewire components are loaded
document.addEventListener('livewire:initialized', function() {
    const numberInputs = document.querySelectorAll('input[type="number"], input[data-convert-numbers]');
    numberInputs.forEach(applyNumberConversion);
});

// Apply when Livewire components update
document.addEventListener('livewire:updated', function() {
    const numberInputs = document.querySelectorAll('input[type="number"], input[data-convert-numbers]');
    numberInputs.forEach(applyNumberConversion);
});

// Debug: Log when conversions happen (remove in production)
window.debugRTLNumbers = function() {
    const inputs = document.querySelectorAll('input[type="number"], input[data-convert-numbers]');
    console.log('RTL Number inputs found:', inputs.length);
    inputs.forEach((input, index) => {
        console.log(`Input ${index + 1}:`, {
            type: input.type,
            hasDataAttribute: input.hasAttribute('data-convert-numbers'),
            hasConversionApplied: input.dataset.numberConversionApplied,
            wireModel: input.getAttribute('wire:model')
        });
    });
};

// Modal scroll handling for mobile
document.addEventListener('livewire:initialized', function () {
    // Handle modal opening/closing for body scroll lock
    Livewire.on('modal-opened', function() {
        document.body.classList.add('modal-open');
    });
    
    Livewire.on('modal-closed', function() {
        document.body.classList.remove('modal-open');
    });
});

// Alternative approach: Listen for modal elements
document.addEventListener('DOMContentLoaded', function() {
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                // Check if a modal was added
                if (node.nodeType === 1 && node.querySelector && node.querySelector('[wire\\:click*="Modal"]')) {
                    document.body.classList.add('modal-open');
                }
            });
            
            mutation.removedNodes.forEach(function(node) {
                // Check if a modal was removed
                if (node.nodeType === 1 && node.querySelector && node.querySelector('[wire\\:click*="Modal"]')) {
                    document.body.classList.remove('modal-open');
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
});

// import Alpine from 'alpinejs'

// window.Alpine = Alpine
// Alpine.start()
