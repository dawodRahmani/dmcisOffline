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
    
    // Keep only numeric characters
    str = str.replace(/[^0-9]/g, '');
    
    // Return empty string if no numbers found
    return str;
};

// Auto-apply conversion to all number inputs
document.addEventListener('DOMContentLoaded', function() {
    // Apply to existing inputs
    const numberInputs = document.querySelectorAll('input[type="number"], input[data-convert-numbers]');
    numberInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = convertPersianToEnglish(this.value);
        });
    });
    
    // Also handle dynamically added inputs (for Livewire components)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1) { // Element node
                    const inputs = node.querySelectorAll ? node.querySelectorAll('input[type="number"], input[data-convert-numbers]') : [];
                    inputs.forEach(input => {
                        input.addEventListener('input', function() {
                            this.value = convertPersianToEnglish(this.value);
                        });
                    });
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
});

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
